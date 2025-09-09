<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Settlements — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Ausgleichsübersicht --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-lg">Ausgleichsvorschlag ({{ $currency }})</h3>

                        <div class="space-x-2">
                            <a href="{{ route('groups.settlements.index', $group) }}"
                               class="px-3 py-2 rounded border border-gray-300 dark:border-gray-600">
                                Standard (ohne Restbudget)
                            </a>
                            <a href="{{ route('groups.settlements.index', [$group, 'finalize' => 1]) }}"
                               class="px-3 py-2 rounded {{ $includeRest ? 'bg-indigo-700 text-white' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                                Endabrechnung (Restbudget einbeziehen)
                            </a>
                        </div>
                    </div>

                    {{-- Netto je User --}}
                    <h4 class="font-semibold mb-2">Netto-Salden</h4>
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-3 py-2">User</th>
                                <th class="px-3 py-2">Netto ({{ $currency }})</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $names = $group->users->pluck('name','id');
                                $sum = 0;
                            @endphp
                            @forelse($net as $uid => $val)
                                @php $sum += $val; @endphp
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="px-3 py-2">{{ $names[$uid] ?? ('User #'.$uid) }}</td>
                                    <td class="px-3 py-2 {{ $val > 0 ? 'text-green-600' : ($val < 0 ? 'text-red-600' : '') }}">
                                        {{ number_format($val, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="px-3 py-2" colspan="2">Keine Daten.</td></tr>
                            @endforelse
                            </tbody>
                            <tfoot>
                            <tr class="border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                <th class="px-3 py-2 text-right">Summe</th>
                                <th class="px-3 py-2">{{ number_format($sum, 2) }}</th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Minimale Transaktionen --}}
                    <h4 class="font-semibold mb-2">Vorgeschlagene Transaktionen (minimal)</h4>
                    @if(empty($suggested))
                        <p>Alles ist bereits ausgeglichen.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-3 py-2">Von</th>
                                    <th class="px-3 py-2">An</th>
                                    <th class="px-3 py-2">Betrag ({{ $currency }})</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($suggested as $tr)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
                                        <td class="px-3 py-2">{{ $names[$tr['from']] ?? ('User #'.$tr['from']) }}</td>
                                        <td class="px-3 py-2">{{ $names[$tr['to']]   ?? ('User #'.$tr['to'])   }}</td>
                                        <td class="px-3 py-2">{{ number_format($tr['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="text-xs text-gray-500 mt-2">
                            Hinweis: Dieser Vorschlag berücksichtigt {{ $includeRest ? 'auch das Restbudget der CashBoxen' : 'alle Online-Zahlungen und bereits aus CashBoxen bezahlte Ausgaben, jedoch kein Restbudget der CashBoxen' }}.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Bisher erfasste Settlements --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4 space-x-3">
                        <a href="{{ route('groups.settlements.create', $group) }}"
                           class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add settlement</a>
                        <a href="{{ route('groups.show', $group) }}" class="text-blue-600 hover:underline">Back to group</a>
                    </div>

                    @if ($settlements->isEmpty())
                        <p>No settlements yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-3 py-2">Paid at</th>
                                    <th class="px-3 py-2">From</th>
                                    <th class="px-3 py-2">To</th>
                                    <th class="px-3 py-2">Amount ({{ $group->home_currency }})</th>
                                    <th class="px-3 py-2">Method</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($settlements as $s)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
                                        <td class="px-3 py-2">{{ $s->paid_at?->toDateString() }}</td>
                                        <td class="px-3 py-2">{{ optional($s->fromUser)->name ?? 'User #'.$s->from_user_id }}</td>
                                        <td class="px-3 py-2">{{ optional($s->toUser)->name   ?? 'User #'.$s->to_user_id   }}</td>
                                        <td class="px-3 py-2">{{ number_format($s->amount_home, 2) }}</td>
                                        <td class="px-3 py-2">{{ $s->method ?? '—' }}</td>
                                        <td class="px-3 py-2">
                                            <a class="text-blue-600 hover:underline" href="{{ route('groups.settlements.show', [$group, $s]) }}">Show</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">{{ $settlements->links() }}</div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
