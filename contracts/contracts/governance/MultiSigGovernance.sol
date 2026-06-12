// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

contract MultiSigGovernance {
    event ProposalCreated(bytes32 indexed id, address target, uint256 value, bytes data);
    function propose(address target, uint256 value, bytes calldata data) external returns (bytes32 id) {
        id = keccak256(abi.encode(target, value, data, block.timestamp));
        emit ProposalCreated(id, target, value, data);
    }
}
