<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCashBoxRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'currency' => ['required','string','size:3'],
            'name'     => ['nullable','string','max:255'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $group = $this->route('group');
            $cashBox = $this->route('cash_box');
            if ($group && $cashBox) {
                $exists = \App\Models\CashBox::query()
                    ->where('group_id', $group->id)
                    ->whereRaw('LOWER(currency) = ?', [strtolower($this->currency ?? '')])
                    ->where('id','!=',$cashBox->id)
                    ->exists();
                if ($exists) {
                    $v->errors()->add('currency', 'A cash box for this currency already exists in this group.');
                }
            }
        });
    }
}
