// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

import "@openzeppelin/contracts/token/ERC20/ERC20.sol";
import "@openzeppelin/contracts/access/AccessControl.sol";

contract DebtToken is ERC20, AccessControl {
    bytes32 public constant POOL_ROLE = keccak256("POOL_ROLE");
    constructor() ERC20("DeFi Debt Token", "dDEBT") { _grantRole(DEFAULT_ADMIN_ROLE, msg.sender); }
    function mint(address to, uint256 amount) external onlyRole(POOL_ROLE) { _mint(to, amount); }
    function burn(address from, uint256 amount) external onlyRole(POOL_ROLE) { _burn(from, amount); }
}
