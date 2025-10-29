<?php

namespace App\DTO;

use Illuminate\Http\Request;

readonly class TransactionData
{
    public function __construct(
        public int    $userId,
        public float  $amount,
        public string $comment,
        public ?int   $relatedUserId = null
    ) {}

    public static function fromRequest(Request $request, string $type): self
    {
        $data = match ($type) {
            'deposit', 'withdraw' => [
                'userId' => (int) $request->input('user_id'),
                'amount' => (float) $request->input('amount'),
                'comment' => $request->input('comment'),
            ],
            'transfer_out' => [
                'userId' => (int) $request->input('from_user_id'),
                'amount' => (float) $request->input('amount'),
                'comment' => $request->input('comment'),
                'relatedUserId' => (int) $request->input('to_user_id'),
            ],
            'transfer_in' => [
                'userId' => (int) $request->input('to_user_id'),
                'amount' => (float) $request->input('amount'),
                'comment' => $request->input('comment'),
                'relatedUserId' => (int) $request->input('from_user_id'),
            ],
            default => throw new \InvalidArgumentException("Invalid transaction type: {$type}")
        };

        return new self(...$data);
    }
}
