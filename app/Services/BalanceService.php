<?php

namespace App\Services;

use App\Contracts\Services\BalanceServiceInterface;
use App\Contracts\Services\TransactionServiceInterface;
use App\Contracts\Repositories\BalanceRepositoryInterface;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTO\TransactionData;
use App\Exceptions\InsufficientFundsException;
use App\Exceptions\UserNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BalanceService implements BalanceServiceInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private BalanceRepositoryInterface $balanceRepository,
        private TransactionServiceInterface $transactionService
    ) {}

    public function deposit(TransactionData $transactionData): void
    {
        try {
            DB::transaction(function () use ($transactionData) {
                $this->userRepository->findOrFail($transactionData->userId);

                $balance = $this->balanceRepository->lockForUpdate($transactionData->userId);
                $newBalance = $balance->amount + $transactionData->amount;

                $this->balanceRepository->updateBalance($transactionData->userId, $newBalance);
                $this->transactionService->createDepositTransaction($transactionData);
            });
        } catch (ModelNotFoundException $e) {
            throw new UserNotFoundException();
        }
    }

    public function withdraw(TransactionData $transactionData): void
    {
        try {
            DB::transaction(function () use ($transactionData) {
                $this->userRepository->findOrFail($transactionData->userId);

                $balance = $this->balanceRepository->lockForUpdate($transactionData->userId);

                if ($balance->amount < $transactionData->amount) {
                    throw new InsufficientFundsException();
                }

                $newBalance = $balance->amount - $transactionData->amount;
                $this->balanceRepository->updateBalance($transactionData->userId, $newBalance);
                $this->transactionService->createWithdrawTransaction($transactionData);
            });
        } catch (ModelNotFoundException $e) {
            throw new UserNotFoundException();
        }
    }

    public function transfer(TransactionData $fromTransaction, TransactionData $toTransaction): void
    {
        try {
            DB::transaction(function () use ($fromTransaction, $toTransaction) {
                $this->userRepository->findOrFail($fromTransaction->userId);
                $this->userRepository->findOrFail($toTransaction->userId);

                $userIds = [$fromTransaction->userId, $toTransaction->userId];
                sort($userIds);

                $balanceFrom = $this->balanceRepository->lockForUpdate($userIds[0]);
                $balanceTo = $this->balanceRepository->lockForUpdate($userIds[1]);

                if ($balanceFrom->amount < $fromTransaction->amount) {
                    throw new InsufficientFundsException();
                }

                $newBalanceFrom = $balanceFrom->amount - $fromTransaction->amount;
                $newBalanceTo = $balanceTo->amount + $toTransaction->amount;

                $this->balanceRepository->updateBalance($fromTransaction->userId, $newBalanceFrom);
                $this->balanceRepository->updateBalance($toTransaction->userId, $newBalanceTo);
                $this->transactionService->createTransferTransactions($fromTransaction, $toTransaction);
            });
        } catch (ModelNotFoundException $e) {
            throw new UserNotFoundException();
        }
    }

    public function getBalance(int $userId): float
    {
        try {
            $this->userRepository->findOrFail($userId);
            return $this->balanceRepository->getBalance($userId);
        } catch (ModelNotFoundException $e) {
            throw new UserNotFoundException();
        }
    }
}
