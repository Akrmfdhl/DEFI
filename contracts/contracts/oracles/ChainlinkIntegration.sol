// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

import "@openzeppelin/contracts/access/AccessControl.sol";

contract ChainlinkIntegration is AccessControl {
    bytes32 public constant ORACLE_ADMIN_ROLE = keccak256("ORACLE_ADMIN_ROLE");
    mapping(address => uint256) private prices;

    event PriceUpdated(address indexed asset, uint256 price);

    constructor() {
        _grantRole(DEFAULT_ADMIN_ROLE, msg.sender);
        _grantRole(ORACLE_ADMIN_ROLE, msg.sender);
    }

    function setPrice(address asset, uint256 price) external onlyRole(ORACLE_ADMIN_ROLE) {
        require(price > 0, "invalid price");
        prices[asset] = price;
        emit PriceUpdated(asset, price);
    }

    function getPrice(address asset) external view returns (uint256) {
        uint256 price = prices[asset];
        require(price > 0, "missing price");
        return price;
    }
}
