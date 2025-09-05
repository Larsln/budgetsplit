<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Expense #{{ $expense->id }} — {{ $group->name }}</h2></x-slot>
    <div class="py-12"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status')) <div class="mb-4 text-green-700 dark:text-green-300">{{ session('status') }}</div> @endif

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div><dt class="font-semibold">Name</dt><dd>{{ $expense->name }}</dd></div>
                        <div><dt class="font-semibold">Paid at</dt><dd>{{ $expense->paid_at }}</dd></div>
                        <div><dt class="font-semibold">Amount</dt><dd>{{ $expense->amount }} {{ $expense->currency }}</dd></div>
                        <div><dt class="font-semibold">Home</dt><dd>{{ $expense->amount_home }} {{ $group->home_currency }}</dd></div>
                        <div><dt class="font-semibold">Type</dt><dd>{{ ucfirst($expense->type) }}</dd></div>
                        <div class="sm:col-span-2"><dt class="font-semibold">Description</dt><dd>{{ $expense->description ?? '—' }}</dd></div>
                    </dl>

                    <h3 class="mt-6 mb-2 font-semibold">Payments</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700"><tr>
                                <th class="px-3 py-2">Payer</th>
                                <th class="px-3 py-2">Amount</th>
                                <th class="px-3 py-2">Rate</th>
                                <th class="px-3 py-2">Home</th>
                                <th class="px-3 py-2">Note</th>
                            </tr></thead>
                            <tbody>
                            @foreach ($expense->payments as $p)
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="px-3 py-2">
                                        @if($p->payer_type === \App\Models\CashBox::class)
                                            CashBox #{{ $p->payer_id }}
                                        @else
                                            {{ optional($p->payer)->name ?? ('User #'.$p->payer_id) }}
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $p->amount }} {{ $expense->currency }}</td>
                                    <td class="px-3 py-2">{{ $p->rate_to_home }}</td>
                                    <td class="px-3 py-2">{{ $p->amount_home }} {{ $group->home_currency }}</td>
                                    <td class="px-3 py-2">{{ $p->note }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <h3 class="mt-6 mb-2 font-semibold">Splits</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700"><tr>
                                <th class="px-3 py-2">User</th>
                                <th class="px-3 py-2">Share (home)</th>
                            </tr></thead>
                            <tbody>
                            @foreach ($expense->splits as $s)
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="px-3 py-2">{{ optional($s->user)->name ?? ('User #'.$s->user_id) }}</td>
                                    <td class="px-3 py-2">{{ $s->share_home }} {{ $group->home_currency }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6"><a class="text-blue-600 hover:underline" href="{{ route('groups.expenses.index', $group) }}">Back to expenses</a></div>
                </div>
            </div>
        </div></div>
</x-app-layout>
