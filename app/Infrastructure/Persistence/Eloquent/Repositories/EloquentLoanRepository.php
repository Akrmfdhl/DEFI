<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Lending\Entities\Loan;
use App\Domain\Lending\Repositories\LoanRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\LoanModel;

final class EloquentLoanRepository implements LoanRepositoryInterface
{
    public function create(Loan $loan): Loan
    {
        $model = LoanModel::query()->create([
            'user_id' => $loan->userId,
            'borrow_asset' => $loan->borrowAsset,
            'collateral_asset' => $loan->collateralAsset,
            'principal_amount' => $loan->principalAmount,
            'status' => $loan->status,
            'tx_hash' => $loan->txHash,
        ]);

        return $this->map($model);
    }

    public function findById(int $id): ?Loan
    {
        $model = LoanModel::query()->find($id);
        return $model ? $this->map($model) : null;
    }

    public function listByUser(int $userId): array
    {
        return LoanModel::query()->where('user_id', $userId)->latest()->get()->map(fn ($m) => $this->map($m))->all();
    }

    public function updateStatus(int $id, string $status, ?string $txHash = null): void
    {
        LoanModel::query()->whereKey($id)->update(array_filter(['status' => $status, 'tx_hash' => $txHash]));
    }

    private function map(LoanModel $model): Loan
    {
        return new Loan($model->id, $model->user_id, $model->borrow_asset, $model->collateral_asset, $model->principal_amount, $model->status, $model->tx_hash);
    }
}
