<?php

namespace App\Interfaces\Http\Controllers\Api\V1;

use App\Application\Lending\Commands\CreateLoanCommand;
use App\Application\Lending\Commands\RepayLoanCommand;
use App\Application\Lending\Handlers\CreateLoanHandler;
use App\Application\Lending\Handlers\RepayLoanHandler;
use App\Application\Lending\Queries\GetUserLoansQuery;
use App\Interfaces\Http\Requests\CreateLoanRequest;
use App\Interfaces\Http\Resources\LoanResource;
use Illuminate\Http\Request;

final class LoanController
{
    public function index(Request $request, GetUserLoansQuery $query)
    {
        return LoanResource::collection($query->execute($request->user()->id));
    }

    public function store(CreateLoanRequest $request, CreateLoanHandler $handler)
    {
        $loan = $handler->handle(new CreateLoanCommand(
            $request->user()->id,
            $request->string('borrow_asset')->toString(),
            $request->string('collateral_asset')->toString(),
            $request->string('amount')->toString()
        ));

        return (new LoanResource($loan))->response()->setStatusCode(201);
    }

    public function repay(int $loan, Request $request, RepayLoanHandler $handler)
    {
        $request->validate(['amount' => ['required', 'numeric', 'gt:0'], 'tx_hash' => ['nullable', 'regex:/^0x[a-fA-F0-9]{64}$/']]);
        $handler->handle(new RepayLoanCommand($loan, $request->user()->id, $request->string('amount')->toString(), $request->input('tx_hash')));
        return response()->json(['status' => 'repayment_submitted']);
    }
}
