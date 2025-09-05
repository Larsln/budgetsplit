<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Add expense — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- Global errors --}}
                    @if ($errors->any())
                        <div class="mb-4 p-3 rounded bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300">
                            <ul class="list-disc ml-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" action="{{ route('groups.expenses.store', $group) }}" id="expenseForm" class="space-y-6">
                        @csrf

                        {{-- Basic info --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1">Name</label>
                                <input name="name" value="{{ old('name') }}"
                                       class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                              text-gray-900 dark:text-gray-100">
                                @error('name') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block mb-1">Paid at</label>
                                <input name="paid_at" type="date" value="{{ old('paid_at', now()->toDateString()) }}"
                                       class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                              text-gray-900 dark:text-gray-100">
                                @error('paid_at') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                            <div>
                                <label class="block mb-1">Mode</label>
                                <select name="mode" id="mode"
                                        class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                               text-gray-900 dark:text-gray-100">
                                    <option value="online" {{ old('mode','online')==='online' ? 'selected' : '' }}>Online (home)</option>
                                    <option value="cash"   {{ old('mode')==='cash' ? 'selected' : '' }}>Cash</option>
                                </select>
                                @error('mode') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block mb-1">Amount</label>
                                <input name="amount" id="amount" type="number" step="0.0001" min="0" value="{{ old('amount') }}"
                                       class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                              text-gray-900 dark:text-gray-100">
                                @error('amount') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block mb-1">Currency</label>
                                <input name="currency" id="currency" maxlength="3"
                                       value="{{ old('currency', $group->home_currency) }}"
                                       class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                              text-gray-900 dark:text-gray-100">
                                <div class="text-xs text-gray-500 mt-1">
                                    Online ⇒ {{ $group->home_currency }} (fix); Cash ⇒ frei wählbar
                                </div>
                                @error('currency') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Cash-only: CashBox Auswahl --}}
                        <div id="cashBoxWrap" class="grid grid-cols-1 sm:grid-cols-2 gap-4" style="display:none;">
                            <div>
                                <label class="block mb-1">Cash box (currency must match)</label>
                                <select name="cash_box_id" id="cash_box_id"
                                        class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                               text-gray-900 dark:text-gray-100">
                                    <option value="">— choose —</option>
                                    @foreach($cashBoxes as $cb)
                                        <option value="{{ $cb->id }}" data-currency="{{ $cb->currency }}"
                                            {{ (string)old('cash_box_id')===(string)$cb->id ? 'selected' : '' }}>
                                            #{{ $cb->id }} — {{ $cb->name ?? 'CashBox' }} ({{ $cb->currency }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('cash_box_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>
                            <div class="flex items-end">
                <span class="text-sm text-gray-500">
                  Wähle die CashBox für Cash-Zahlungen. Der Home-Wert wird über den WAC der CashBox berechnet.
                </span>
                            </div>
                        </div>

                        <div>
                            <label class="block mb-1">Description (optional)</label>
                            <textarea name="description" rows="3"
                                      class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                               text-gray-900 dark:text-gray-100">{{ old('description') }}</textarea>
                            @error('description') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        {{-- Beneficiaries: wer profitiert --}}
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold">Beneficiaries (Begünstigte des Kaufs)</h3>
                                <div class="space-x-2 text-sm flex items-center">
                                    <span>Modus:</span>
                                    <button type="button" id="benefModePercent"
                                            class="px-2 py-1 rounded bg-gray-200 dark:bg-gray-700">%</button>
                                    <button type="button" id="benefModeAbsolute"
                                            class="px-2 py-1 rounded bg-gray-200 dark:bg-gray-700">Abs</button>
                                    <button type="button" id="benefSplitEqual"
                                            class="ml-3 px-2 py-1 rounded bg-green-600 text-white">gleichmäßig</button>
                                </div>
                            </div>

                            <div class="mt-3 space-y-2">
                                @foreach ($members as $u)
                                    <div class="flex items-center gap-3">
                                        <div class="w-56">{{ $u->name }}</div>
                                        <input type="hidden" name="beneficiaries[{{ $u->id }}][user_id]" value="{{ $u->id }}">
                                        <input type="hidden" name="beneficiaries[{{ $u->id }}][mode]" value="percent" class="benef-mode">
                                        <input name="beneficiaries[{{ $u->id }}][value]" type="number" step="0.01" min="0"
                                               value="{{ old('beneficiaries.'.$u->id.'.value', 0) }}"
                                               class="benef-value w-32 rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                                  text-gray-900 dark:text-gray-100">
                                        <span class="benef-unit text-sm text-gray-500">%</span>
                                    </div>
                                @endforeach
                                <div class="text-xs text-gray-500">
                                    Bei „Abs“ ist die Währung die gleiche wie der Hauptbetrag (Online: {{ $group->home_currency }}, Cash: gewählte Currency).
                                </div>
                            </div>
                            @error('beneficiaries') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
                        </div>

                        {{-- Payers: wer bezahlt hat --}}
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold">Payers (Wer bezahlt hat)</h3>
                                <div class="space-x-2 text-sm flex items-center">
                                    <span>Modus:</span>
                                    <button type="button" id="payerModePercent"
                                            class="px-2 py-1 rounded bg-gray-200 dark:bg-gray-700">%</button>
                                    <button type="button" id="payerModeAbsolute"
                                            class="px-2 py-1 rounded bg-gray-200 dark:bg-gray-700">Abs</button>

                                    <button type="button" id="payerSplitEqual"
                                            class="ml-3 px-2 py-1 rounded bg-green-600 text-white">gleichmäßig</button>

                                    {{-- 100% Budget (Cash) direkt daneben --}}
                                    <button type="button" id="btnBudget100"
                                            class="px-2 py-1 rounded bg-indigo-600 text-white">Budget 100%</button>
                                </div>
                            </div>

                            <div class="mt-3 space-y-2" id="payersList">
                                @foreach ($members as $u)
                                    <div class="flex items-center gap-3">
                                        <div class="w-56">{{ $u->name }}</div>
                                        <input type="hidden" name="payers[user_{{ $u->id }}][type]" value="user">
                                        <input type="hidden" name="payers[user_{{ $u->id }}][id]" value="{{ $u->id }}">
                                        <input type="hidden" name="payers[user_{{ $u->id }}][mode]" value="percent" class="payer-mode">
                                        <input name="payers[user_{{ $u->id }}][value]" type="number" step="0.01" min="0"
                                               value="{{ old('payers.user_'.$u->id.'.value', 0) }}"
                                               class="payer-value w-32 rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                                  text-gray-900 dark:text-gray-100">
                                        <span class="payer-unit text-sm text-gray-500">%</span>
                                    </div>
                                @endforeach

                                {{-- CashBox-Zeile (nur Cash-Mode sichtbar) --}}
                                <div class="flex items-center gap-3" id="payerCashBoxRow" style="display:none;">
                                    <div class="w-56">Budget (CashBox)</div>
                                    <input type="hidden" name="payers[cash_box][type]" value="cash_box">
                                    <input type="hidden" name="payers[cash_box][id]" id="payerCashBoxId" value="">
                                    <input type="hidden" name="payers[cash_box][mode]" value="percent" class="payer-mode">
                                    <input name="payers[cash_box][value]" id="payerCashBoxValue" type="number" step="0.01" min="0"
                                           value="{{ old('payers.cash_box.value', 0) }}"
                                           class="payer-value w-32 rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900
                                text-gray-900 dark:text-gray-100">
                                    <span class="payer-unit text-sm text-gray-500">%</span>
                                </div>
                            </div>

                            <div class="text-xs text-gray-500 mt-1">
                                Online: Währung = {{ $group->home_currency }}, Kurs = 1. Cash: Home-Wert via WAC der CashBox, Kassenbestand wird belastet.
                            </div>
                            @error('payers') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
                        </div>

                        <div class="pt-4">
                            <button class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save expense</button>
                            <a href="{{ route('groups.expenses.index', $group) }}" class="ml-3 text-blue-600 hover:underline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- kleines JS (ohne Framework) --}}
    <script>
        (function(){
            const modeSel     = document.getElementById('mode');
            const currencyInp = document.getElementById('currency');
            const cashWrap    = document.getElementById('cashBoxWrap');
            const cbSelect    = document.getElementById('cash_box_id');
            const payerCash   = document.getElementById('payerCashBoxRow');
            const payerCashId = document.getElementById('payerCashBoxId');
            const payerCashVal= document.getElementById('payerCashBoxValue');
            const btnBudget   = document.getElementById('btnBudget100');
            const amountInp   = document.getElementById('amount');

            const benefModePercentBtn  = document.getElementById('benefModePercent');
            const benefModeAbsoluteBtn = document.getElementById('benefModeAbsolute');
            const benefValues  = document.querySelectorAll('.benef-value');
            const benefModes   = document.querySelectorAll('.benef-mode');
            const benefUnits   = document.querySelectorAll('.benef-unit');
            const benefSplitEq = document.getElementById('benefSplitEqual');

            const payerModePercentBtn  = document.getElementById('payerModePercent');
            const payerModeAbsoluteBtn = document.getElementById('payerModeAbsolute');
            const payerValues  = document.querySelectorAll('.payer-value');
            const payerModes   = document.querySelectorAll('.payer-mode');
            const payerUnits   = document.querySelectorAll('.payer-unit');
            const payerSplitEq = document.getElementById('payerSplitEqual');

            // --- Helfer ---
            function setCashBoxInputsEnabled(enabled) {
                if (payerCashId)  payerCashId.disabled  = !enabled;
                if (payerCashVal) payerCashVal.disabled = !enabled;
            }

            function autoSelectCashBoxMatchingCurrency(force = false) {
                if (modeSel.value !== 'cash') return;

                const cur = (currencyInp.value || '').trim().toUpperCase();
                if (!cur) return;

                const currentOpt = cbSelect.options[cbSelect.selectedIndex];
                const currentCur = currentOpt ? (currentOpt.getAttribute('data-currency') || '').toUpperCase() : '';

                // Wenn bereits passend und nicht "force", nichts tun
                if (!force && cbSelect.value && currentCur === cur) return;

                let foundIndex = -1;
                for (let i = 0; i < cbSelect.options.length; i++) {
                    const opt = cbSelect.options[i];
                    const dc = (opt.getAttribute('data-currency') || '').toUpperCase();
                    if (dc && dc === cur) { foundIndex = i; break; }
                }

                if (foundIndex >= 0) {
                    cbSelect.selectedIndex = foundIndex;
                } else if (!cbSelect.value) {
                    cbSelect.selectedIndex = 0; // — choose —
                }
                syncCashBoxRow();
            }

            // --- UI Umschalten ---
            function setModeUI() {
                const mode = modeSel.value;
                if (mode === 'online') {
                    // Währung fixieren
                    currencyInp.value    = '{{ $group->home_currency }}';
                    currencyInp.readOnly = true;

                    // Cash-spezifisches UI zurücksetzen & deaktivieren
                    cbSelect.value = '';
                    payerCashId.value = '';
                    if (payerCashVal) payerCashVal.value = 0;

                    cashWrap.style.display  = 'none';
                    payerCash.style.display = 'none';
                    setCashBoxInputsEnabled(false);

                    // Budget-Button im Online-Modus ausblenden
                    if (btnBudget) btnBudget.style.display = 'none';
                } else {
                    currencyInp.readOnly = false;
                    cashWrap.style.display  = '';
                    // Budget-Button im Cash-Modus anzeigen
                    if (btnBudget) btnBudget.style.display = '';

                    // Beim Wechsel auf cash passende CashBox auto-wählen
                    autoSelectCashBoxMatchingCurrency(false);
                }
                switchBenefUnits();
                switchPayerUnits();
            }

            function syncCashBoxRow() {
                payerCashId.value = cbSelect.value || '';
                const visible = (modeSel.value === 'cash' && cbSelect.value);
                payerCash.style.display = visible ? '' : 'none';
                setCashBoxInputsEnabled(!!visible);
            }

            // --- Beneficiaries ---
            function switchBenefMode(to) {
                benefModes.forEach(el => el.value = to);
                switchBenefUnits();
            }

            function switchBenefUnits() {
                const to = benefModes[0]?.value || 'percent';
                const unit = (to === 'percent')
                    ? '%'
                    : (modeSel.value === 'online' ? '{{ $group->home_currency }}' : (currencyInp.value || 'CUR'));
                benefUnits.forEach(el => el.textContent = unit);
            }

            function equalSplitBenef() {
                const n = benefValues.length;
                if (!n) return;
                const mode = benefModes[0]?.value || 'percent';
                if (mode === 'percent') {
                    const per = Math.round((100 / n) * 100) / 100;
                    benefValues.forEach((inp, i) => inp.value = (i === n-1) ? (100 - per*(n-1)).toFixed(2) : per.toFixed(2));
                } else {
                    const amt = parseFloat(amountInp.value || '0');
                    if (isNaN(amt) || amt <= 0) return;
                    const per = Math.floor((amt / n) * 100) / 100;
                    benefValues.forEach((inp, i) => inp.value = (i === n-1) ? (amt - per*(n-1)).toFixed(2) : per.toFixed(2));
                }
            }

            // --- Payers ---
            function switchPayerMode(to) {
                payerModes.forEach(el => el.value = to);
                switchPayerUnits();
            }

            function switchPayerUnits() {
                const to = payerModes[0]?.value || 'percent';
                const unit = (to === 'percent')
                    ? '%'
                    : (modeSel.value === 'online' ? '{{ $group->home_currency }}' : (currencyInp.value || 'CUR'));
                payerUnits.forEach(el => el.textContent = unit);
            }

            function equalSplitPayers() {
                const mode = payerModes[0]?.value || 'percent';
                const all = Array.from(payerValues)
                    .filter(inp => inp.closest('#payerCashBoxRow')?.style.display !== 'none' || inp.closest('#payerCashBoxRow') === null);
                if (!all.length) return;

                if (mode === 'percent') {
                    const n = all.length;
                    const per = Math.round((100 / n) * 100) / 100;
                    all.forEach((inp, i) => inp.value = (i === n-1) ? (100 - per*(n-1)).toFixed(2) : per.toFixed(2));
                } else {
                    const amt = parseFloat(amountInp.value || '0');
                    if (isNaN(amt) || amt <= 0) return;
                    const n = all.length;
                    const per = Math.floor((amt / n) * 10000) / 10000; // 4 Nachkommastellen
                    all.forEach((inp, i) => inp.value = (i === n-1) ? (amt - per*(n-1)).toFixed(4) : per.toFixed(4));
                }
            }

            function budget100() {
                // CashBox kriegt alles (sofern sichtbar), andere 0
                const mode = payerModes[0]?.value || 'percent';
                payerValues.forEach(inp => inp.value = 0);
                if (payerCashVal && payerCash.style.display !== 'none') {
                    payerCashVal.value = (mode === 'percent') ? 100 : (amountInp.value || 0);
                }
            }

            // --- Events ---
            modeSel.addEventListener('change', setModeUI);

            currencyInp.addEventListener('input', () => {
                switchBenefUnits();
                switchPayerUnits();
                // Bei cash dynamisch passende CashBox wählen
                autoSelectCashBoxMatchingCurrency(false);
            });

            cbSelect.addEventListener('change', syncCashBoxRow);

            benefModePercentBtn.addEventListener('click', () => switchBenefMode('percent'));
            benefModeAbsoluteBtn.addEventListener('click', () => switchBenefMode('absolute'));
            benefSplitEq.addEventListener('click', equalSplitBenef);

            payerModePercentBtn.addEventListener('click', () => switchPayerMode('percent'));
            payerModeAbsoluteBtn.addEventListener('click', () => switchPayerMode('absolute'));
            payerSplitEq.addEventListener('click', equalSplitPayers);

            if (btnBudget) btnBudget.addEventListener('click', budget100);

            // --- Init ---
            setModeUI();
            syncCashBoxRow();
            switchBenefMode('percent');
            switchPayerMode('percent');

            // Falls Seite schon mit "cash" + Currency geladen wird: versuchen, passende CashBox zu wählen
            autoSelectCashBoxMatchingCurrency(true);
        })();
    </script>


</x-app-layout>
