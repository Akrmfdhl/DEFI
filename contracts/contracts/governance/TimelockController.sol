// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

import "@openzeppelin/contracts/governance/TimelockController.sol" as OZ;

contract PlatformTimelockController is OZ.TimelockController {
    constructor(uint256 minDelay, address[] memory proposers, address[] memory executors, address admin)
        OZ.TimelockController(minDelay, proposers, executors, admin) {}
}
