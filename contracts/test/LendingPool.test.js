const { expect } = require('chai');
const { ethers } = require('hardhat');

describe('LendingPool', function () {
  async function fixture() {
    const [admin, lender, borrower] = await ethers.getSigners();
    const Token = await ethers.getContractFactory('MockERC20');
    const usdc = await Token.deploy('USD Coin', 'USDC', 18);
    const weth = await Token.deploy('Wrapped Ether', 'WETH', 18);
    const Oracle = await ethers.getContractFactory('ChainlinkIntegration');
    const oracle = await Oracle.deploy();
    const Vault = await ethers.getContractFactory('CollateralVault');
    const vault = await Vault.deploy();
    const Interest = await ethers.getContractFactory('InterestRateModel');
    const interest = await Interest.deploy(ethers.parseEther('0.8'), ethers.parseEther('0.02'), ethers.parseEther('0.1'), ethers.parseEther('1'));
    const Pool = await ethers.getContractFactory('LendingPool');
    const pool = await Pool.deploy(await vault.getAddress(), await interest.getAddress(), await oracle.getAddress());
    await vault.grantRole(await vault.POOL_ROLE(), await pool.getAddress());
    await oracle.setPrice(await usdc.getAddress(), ethers.parseEther('1'));
    await oracle.setPrice(await weth.getAddress(), ethers.parseEther('2000'));
    await pool.createPool(await usdc.getAddress(), 7000, 8000, 1000);
    await pool.createPool(await weth.getAddress(), 7000, 8000, 1000);
    await usdc.mint(lender.address, ethers.parseEther('100000'));
    await weth.mint(borrower.address, ethers.parseEther('10'));
    return { admin, lender, borrower, usdc, weth, oracle, vault, pool };
  }

  it('allows deposit and borrow against collateral', async function () {
    const { lender, borrower, usdc, weth, vault, pool } = await fixture();
    await usdc.connect(lender).approve(await pool.getAddress(), ethers.parseEther('10000'));
    await pool.connect(lender).deposit(await usdc.getAddress(), ethers.parseEther('10000'));
    await weth.connect(borrower).approve(await vault.getAddress(), ethers.parseEther('1'));
    await vault.connect(borrower).depositCollateral(await weth.getAddress(), ethers.parseEther('1'));
    await expect(pool.connect(borrower).borrow(await usdc.getAddress(), ethers.parseEther('1000'), await weth.getAddress()))
      .to.emit(pool, 'Borrowed');
  });

  it('reverts overborrow', async function () {
    const { lender, borrower, usdc, weth, vault, pool } = await fixture();
    await usdc.connect(lender).approve(await pool.getAddress(), ethers.parseEther('10000'));
    await pool.connect(lender).deposit(await usdc.getAddress(), ethers.parseEther('10000'));
    await weth.connect(borrower).approve(await vault.getAddress(), ethers.parseEther('1'));
    await vault.connect(borrower).depositCollateral(await weth.getAddress(), ethers.parseEther('1'));
    await expect(pool.connect(borrower).borrow(await usdc.getAddress(), ethers.parseEther('5000'), await weth.getAddress()))
      .to.be.reverted;
  });
});
