<?php

namespace App\Services;

use App\Contracts\Services\TransactionServiceInterface;
use App\Contracts\Repositories\TransactionRepositoryInterface;
use App\DTO\TransactionData;

class TransactionService implements TransactionServiceInterface
{
    public function __construct(
        private TransactionRepositoryInterface $transactionRepository
    ) {}

    public function createDepositTransaction(TransactionData $transactionData): void
    {
        $this->transactionRepository->create([
            'user_id' => $transactionData->userId,
            'type' => 'deposit',
            'amount' => $transactionData->amount,
            'comment' => $transactionData->comment,
        ]);
    }

    public function createWithdrawTransaction(TransactionData $transactionData): void
    {
        $this->transactionRepository->create([
            'user_id' => $transactionData->userId,
            'type' => 'withdraw',
            'amount' => $transactionData->amount,
            'comment' => $transactionData->comment,
        ]);
    }

    public function createTransferTransactions(TransactionData $fromTransaction, TransactionData $toTransaction): void
    {
        $this->transactionRepository->create([
            'user_id' => $fromTransaction->userId,
            'type' => 'transfer_out',
            'amount' => $fromTransaction->amount,
            'comment' => $fromTransaction->comment,
            'related_user_id' => $toTransaction->userId,
        ]);

        $this->transactionRepository->create([
            'user_id' => $toTransaction->userId,
            'type' => 'transfer_in',
            'amount' => $toTransaction->amount,
            'comment' => $toTransaction->comment,
            'related_user_id' => $fromTransaction->userId,
        ]);
    }
}
