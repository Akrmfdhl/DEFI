<?php

use App\Application\Lending\Commands\CreateLoanCommand;
use App\Application\Lending\Handlers\CreateLoanHandler;
use App\Domain\Lending\Entities\Loan;
use App\Domain\Lending\Repositories\LoanRepositoryInterface;

it('creates pending onchain loan', function () {
    $repo = new class implements LoanRepositoryInterface {
        public function create(Loan $loan): Loan { return new Loan(1, $loan->userId, $loan->borrowAsset, $loan->collateralAsset, $loan->principalAmount, $loan->status); }
        public function findById(int $id): ?Loan { return null; }
        public function listByUser(int $userId): array { return []; }
        public function updateStatus(int $id, string $status, ?string $txHash = null): void {}
    };

    $loan = (new CreateLoanHandler($repo))->handle(new CreateLoanCommand(7, '0x0000000000000000000000000000000000000001', '0x0000000000000000000000000000000000000002', '100'));

    expect($loan->id)->toBe(1)
        ->and($loan->status)->toBe('pending_onchain');
});
