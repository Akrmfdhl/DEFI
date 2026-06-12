// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

contract InterestRateModel {
    uint256 public constant PRECISION = 1e18;
    uint256 public immutable kink;
    uint256 public immutable baseRate;
    uint256 public immutable multiplier;
    uint256 public immutable jumpMultiplier;

    constructor(uint256 _kink, uint256 _baseRate, uint256 _multiplier, uint256 _jumpMultiplier) {
        kink = _kink;
        baseRate = _baseRate;
        multiplier = _multiplier;
        jumpMultiplier = _jumpMultiplier;
    }

    function getBorrowRate(uint256 utilization) external view returns (uint256) {
        if (utilization <= kink) return baseRate + ((multiplier * utilization) / PRECISION);
        uint256 normalRate = baseRate + ((multiplier * kink) / PRECISION);
        return normalRate + ((jumpMultiplier * (utilization - kink)) / PRECISION);
    }

    function getSupplyRate(uint256 utilization, uint256 reserveFactor) external view returns (uint256) {
        uint256 borrowRate = this.getBorrowRate(utilization);
        uint256 rateToPool = (borrowRate * (PRECISION - reserveFactor)) / PRECISION;
        return (utilization * rateToPool) / PRECISION;
    }
}
