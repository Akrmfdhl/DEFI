const hre = require('hardhat');

async function main() {
  const [deployer] = await hre.ethers.getSigners();
  const Oracle = await hre.ethers.getContractFactory('ChainlinkIntegration');
  const oracle = await Oracle.deploy();
  await oracle.waitForDeployment();

  const Vault = await hre.ethers.getContractFactory('CollateralVault');
  const vault = await Vault.deploy();
  await vault.waitForDeployment();

  const Interest = await hre.ethers.getContractFactory('InterestRateModel');
  const interest = await Interest.deploy(hre.ethers.parseEther('0.8'), hre.ethers.parseEther('0.02'), hre.ethers.parseEther('0.1'), hre.ethers.parseEther('1'));
  await interest.waitForDeployment();

  const Pool = await hre.ethers.getContractFactory('LendingPool');
  const pool = await Pool.deploy(await vault.getAddress(), await interest.getAddress(), await oracle.getAddress());
  await pool.waitForDeployment();

  await vault.grantRole(await vault.POOL_ROLE(), await pool.getAddress());

  console.log(JSON.stringify({
    deployer: deployer.address,
    oracle: await oracle.getAddress(),
    vault: await vault.getAddress(),
    interest: await interest.getAddress(),
    lendingPool: await pool.getAddress()
  }, null, 2));
}

main().catch((error) => { console.error(error); process.exitCode = 1; });
