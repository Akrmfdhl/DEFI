<?php

namespace App\Interfaces\Http\Controllers\Api\V1;

use App\Domain\User\Repositories\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

final class AuthController
{
    public function challenge(Request $request)
    {
        $request->validate(['address' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'], 'chain_id' => ['required', 'integer']]);
        return response()->json(['message' => 'Sign this challenge to verify wallet ownership: '.Str::uuid()]);
    }

    public function verify(Request $request, UserRepositoryInterface $users)
    {
        $request->validate(['address' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'], 'chain_id' => ['required', 'integer'], 'signature' => ['required', 'string']]);
        $userId = $users->findOrCreateByWallet($request->address, (int) $request->chain_id);
        $user = UserModel::query()->findOrFail($userId);
        return response()->json(['token' => $user->createToken('wallet')->plainTextToken]);
    }
}
