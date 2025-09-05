<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        // create wird über Policy im Controller geprüft
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'          => ['required','string','max:255'],
            'home_currency' => ['required','string','size:3'],
            'member_ids'    => ['nullable','array'],
            'member_ids.*'  => ['integer','exists:users,id'],
        ];
    }

}
