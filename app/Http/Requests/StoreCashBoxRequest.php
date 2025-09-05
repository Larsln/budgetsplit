<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCashBoxRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $groupId = $this->route('group')?->id;

        return [
            'currency' => ['required','string','size:3'],
            'name'     => ['nullable','string','max:255'],
            // unique je group_id + currency
            // Hinweis: Für Postgres ggf. Rule::unique()->where(...)
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $group = $this->route('group');
            if ($group) {
                $exists = \App\Models\CashBox::query()
                    ->where('group_id', $group->id)
                    ->whereRaw('LOWER(currency) = ?', [strtolower($this->currency ?? '')])
                    ->exists();
                if ($exists) {
                    $v->errors()->add('currency', 'A cash box for this currency already exists in this group.');
                }
            }
        });
    }
}
