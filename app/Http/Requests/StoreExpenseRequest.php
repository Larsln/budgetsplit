<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Vor der eigentlichen Validation: Request-Daten bereinigen,
     * damit keine „required“-Fehler für irrelevante Felder entstehen.
     */
    protected function prepareForValidation(): void
    {
        $mode = $this->input('mode');

        // Currency nach UPPERCASE normalisieren (falls vorhanden)
        if ($this->filled('currency')) {
            $this->merge(['currency' => strtoupper((string) $this->input('currency'))]);
        }

        // Online-Modus: cash_box_id und payers.cash_box entfernen
        if ($mode === 'online') {
            $this->merge(['cash_box_id' => null]);

            $payers = $this->input('payers', []);
            if (isset($payers['cash_box'])) {
                unset($payers['cash_box']);
                $this->merge(['payers' => $payers]);
            }
        }

        // Cash-Modus: leere cash_box payer-Zeile entfernen (falls id leer)
        if ($mode === 'cash') {
            $payers = $this->input('payers', []);
            if (isset($payers['cash_box']) && empty($payers['cash_box']['id'])) {
                unset($payers['cash_box']);
                $this->merge(['payers' => $payers]);
            }
        }
    }

    public function rules(): array
    {
        $group = $this->route('group');
        $groupId = $group?->id;

        return [
            // Grunddaten
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'paid_at'     => ['required', 'date'],
            'mode'        => ['required', Rule::in(['online','cash'])],
            'amount'      => ['required', 'numeric', 'min:0'],

            // Currency: bei online ignoriert (Service/Controller), hier nur Format absichern
            'currency'    => ['nullable', 'string', 'size:3'],

            // CashBox: nur im Cash-Modus erforderlich; außerdem zur Gruppe passend
            'cash_box_id' => [
                'nullable',
                'integer',
                Rule::exists('cash_boxes', 'id')->when($groupId, fn($r) => $r->where('group_id', $groupId)),
                Rule::requiredIf(fn () => $this->input('mode') === 'cash'),
            ],

            // Beneficiaries (einfache Grundvalidierung – Feinschliff macht Controller/Service)
            'beneficiaries'                   => ['required', 'array', 'min:1'],
            'beneficiaries.*.user_id'         => ['required', 'integer', 'exists:users,id'],
            'beneficiaries.*.mode'            => ['required', Rule::in(['percent','absolute'])],
            'beneficiaries.*.value'           => ['required', 'numeric', 'min:0'],

            // Payers: NICHT pauschal cash_box.* erzwingen; nur Grundvalidierung
            'payers'                          => ['required', 'array', 'min:1'],
            'payers.*.type'                   => ['required', Rule::in(['user','cash_box'])],
            'payers.*.mode'                   => ['required', Rule::in(['percent','absolute'])],
            'payers.*.value'                  => ['required', 'numeric', 'min:0'],

            // Für user-Zeilen eine generische ID-Regel (cash_box wird separat im after() geprüft)
            'payers.*.id'                     => ['required', 'integer'],
        ];
    }

    /**
     * Zusätzliche, kontextsensitive Prüfungen nach der Standard-Validation.
     * - cash_box Payer nur im Cash-Modus zulassen
     * - cash_box Payer-ID muss existieren (und zur Gruppe passen)
     */
    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $group = $this->route('group');
            $groupId = $group?->id;

            // CashBox-Unique (separat von Expenses, aus deinem StoreCashBoxRequest übernommen)
            // -> hier NICHT nötig

            $mode = $this->input('mode');
            $payers = $this->input('payers', []);

            foreach ($payers as $key => $row) {
                $type = $row['type'] ?? null;

                if ($type === 'cash_box') {
                    // Nur im Cash-Modus erlaubt
                    if ($mode !== 'cash') {
                        $v->errors()->add("payers.$key.type", 'Cash box payer is only allowed in cash mode.');
                        continue;
                    }

                    // ID muss vorhanden & valide sein
                    $cashBoxId = $row['id'] ?? null;
                    if (!is_numeric($cashBoxId) || (int)$cashBoxId <= 0) {
                        $v->errors()->add("payers.$key.id", 'The selected cash box is invalid.');
                        continue;
                    }

                    // Existenz & Gruppenzugehörigkeit prüfen
                    $exists = \App\Models\CashBox::query()
                        ->when($groupId, fn($q) => $q->where('group_id', $groupId))
                        ->where('id', (int)$cashBoxId)
                        ->exists();

                    if (!$exists) {
                        $v->errors()->add("payers.$key.id", 'The selected cash box does not exist in this group.');
                    }
                } elseif ($type === 'user') {
                    // Für user-Payer: ID muss existieren
                    $userId = $row['id'] ?? null;
                    if (!is_numeric($userId) || (int)$userId <= 0) {
                        $v->errors()->add("payers.$key.id", 'The selected user is invalid.');
                        continue;
                    }
                    $userExists = \App\Models\User::query()->where('id', (int)$userId)->exists();
                    if (!$userExists) {
                        $v->errors()->add("payers.$key.id", 'The selected user does not exist.');
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'cash_box_id.required_if' => 'Please choose a cash box for cash expenses.',
        ];
    }
}
