<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DepositRequest;
use App\Http\Requests\WithdrawRequest;
use App\Http\Requests\TransferRequest;
use App\Contracts\Services\BalanceServiceInterface;
use App\DTO\TransactionData;
use App\Exceptions\InsufficientFundsException;
use App\Exceptions\UserNotFoundException;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class BalanceController extends Controller
{
    public function __construct(
        private readonly BalanceServiceInterface $balanceService
    ) {}

    public function deposit(DepositRequest $request): JsonResponse
    {
        try {
            $transactionData = TransactionData::fromRequest($request, 'deposit');
            $this->balanceService->deposit($transactionData);

            return response()->json([
                'message' => 'Deposit successful',
                'user_id' => $transactionData->userId,
                'amount' => $transactionData->amount,
            ], ResponseAlias::HTTP_OK);

        } catch (UserNotFoundException $e) {
            return response()->json([
                'error' => 'User not found',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_NOT_FOUND);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Deposit failed',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function withdraw(WithdrawRequest $request): JsonResponse
    {
        try {
            $transactionData = TransactionData::fromRequest($request, 'withdraw');
            $this->balanceService->withdraw($transactionData);

            return response()->json([
                'message' => 'Withdrawal successful',
                'user_id' => $transactionData->userId,
                'amount' => $transactionData->amount,
            ], ResponseAlias::HTTP_OK);

        } catch (UserNotFoundException $e) {
            return response()->json([
                'error' => 'User not found',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_NOT_FOUND);
        } catch (InsufficientFundsException $e) {
            return response()->json([
                'error' => 'Insufficient funds',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_CONFLICT);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Withdrawal failed',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function transfer(TransferRequest $request): JsonResponse
    {
        try {
            $fromTransaction = TransactionData::fromRequest($request, 'transfer_out');
            $toTransaction = TransactionData::fromRequest($request, 'transfer_in');

            $this->balanceService->transfer($fromTransaction, $toTransaction);

            return response()->json([
                'message' => 'Transfer successful',
                'from_user_id' => $fromTransaction->userId,
                'to_user_id' => $toTransaction->userId,
                'amount' => $fromTransaction->amount,
            ], ResponseAlias::HTTP_OK);

        } catch (UserNotFoundException $e) {
            return response()->json([
                'error' => 'User not found',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_NOT_FOUND);
        } catch (InsufficientFundsException $e) {
            return response()->json([
                'error' => 'Insufficient funds',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_CONFLICT);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Transfer failed',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function balance(int $userId): JsonResponse
    {
        try {
            $balance = $this->balanceService->getBalance($userId);

            return response()->json([
                'user_id' => $userId,
                'balance' => $balance,
            ], ResponseAlias::HTTP_OK);

        } catch (UserNotFoundException $e) {
            return response()->json([
                'error' => 'User not found',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_NOT_FOUND);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve balance',
                'message' => $e->getMessage(),
            ], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
