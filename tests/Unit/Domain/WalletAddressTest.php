<?php

use App\Domain\User\ValueObjects\WalletAddress;

it('normalizes wallet address', function () {
    $address = new WalletAddress('0xABCDEFabcdefABCDEFabcdefABCDEFabcdefABCD');
    expect($address->normalized())->toBe('0xabcdefabcdefabcdefabcdefabcdefabcdefabcd');
});

it('rejects invalid wallet address', function () {
    new WalletAddress('not-valid');
})->throws(InvalidArgumentException::class);
