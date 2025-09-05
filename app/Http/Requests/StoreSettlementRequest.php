<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettlementRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array
    {
        return [
            'from_user_id' => ['required','integer','exists:users,id','different:to_user_id'],
            'to_user_id'   => ['required','integer','exists:users,id'],
            'amount_home'  => ['required','numeric','gt:0'],
            'method'       => ['nullable','string','max:100'],
            'paid_at'      => ['nullable','date'],
            'note'         => ['nullable','string','max:1000'],
        ];
    }
}
