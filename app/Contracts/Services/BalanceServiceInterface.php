<?php

namespace App\Contracts\Services;

use App\DTO\TransactionData;

interface BalanceServiceInterface
{
    public function deposit(TransactionData $transactionData): void;
    public function withdraw(TransactionData $transactionData): void;
    public function transfer(TransactionData $fromTransaction, TransactionData $toTransaction): void;
    public function getBalance(int $userId): float;
}
