<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCashDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'foreign_amount' => ['required','numeric','gt:0'],   // z.B. 3000.0001 ok
            'fee_amount'     => ['nullable','numeric','min:0'],
            'source_currency'=> ['required','string','size:3'],
            'source_amount'  => ['required','numeric','gt:0'],   // z.B. 2095.00
            'note'           => ['nullable','string','max:2000'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'source_currency' => strtoupper((string) $this->input('source_currency')),
        ]);
    }
}
