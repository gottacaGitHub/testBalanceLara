<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from_user_id' => 'required|integer|exists:users,id',
            'to_user_id' => 'required|integer|exists:users,id|different:from_user_id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'from_user_id.required' => 'Перевод от пользователя не верен',
            'to_user_id.required' => 'Перевод пользователю неверен',
            'from_user_id.exists' => 'Пользователь не найден',
            'to_user_id.exists' => 'Пользователь уже есть.',
            'to_user_id.different' => 'Пользователи должны быть разными',
            'amount.min' => 'Сумма должна быть больше 0.01.',
        ];
    }
}
