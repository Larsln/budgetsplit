<?php

namespace App\Http\Requests;

use App\Models\Group;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        $group = $this->route('group'); // Route Model Binding
        // Detailprüfung erfolgt im Controller via $this->authorize('update', $group)
        return auth()->check() && $group instanceof Group;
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
