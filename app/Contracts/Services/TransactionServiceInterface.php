<?php

namespace App\Contracts\Services;

use App\DTO\TransactionData;

interface TransactionServiceInterface
{
    public function createDepositTransaction(TransactionData $transactionData): void;
    public function createWithdrawTransaction(TransactionData $transactionData): void;
    public function createTransferTransactions(TransactionData $fromTransaction, TransactionData $toTransaction): void;
}
