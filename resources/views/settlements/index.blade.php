<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Settlements — {{ $group->name }}</h2></x-slot>
    <div class="py-12"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status')) <div class="mb-4 text-green-700 dark:text-green-300">{{ session('status') }}</div> @endif
                    <div class="mb-4 space-x-3">
                        <a href="{{ route('groups.settlements.create', $group) }}" class="px-3 py-2 bg-blue-600 text-white rounded">Add settlement</a>
                        <a href="{{ route('groups.show', $group) }}" class="text-blue-600 hover:underline">Back to group</a>
                    </div>
                    @if($settlements->isEmpty())
                        <p>No settlements yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700"><tr>
                                    <th class="px-3 py-2">Paid at</th>
                                    <th class="px-3 py-2">From</th>
                                    <th class="px-3 py-2">To</th>
                                    <th class="px-3 py-2">Amount</th>
                                    <th class="px-3 py-2">Method</th>
                                    <th class="px-3 py-2"></th>
                                </tr></thead>
                                <tbody>
                                @foreach ($settlements as $s)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
                                        <td class="px-3 py-2">{{ $s->paid_at }}</td>
                                        <td class="px-3 py-2">{{ optional($s->fromUser)->name ?? 'User #'.$s->from_user_id }}</td>
                                        <td class="px-3 py-2">{{ optional($s->toUser)->name ?? 'User #'.$s->to_user_id }}</td>
                                        <td class="px-3 py-2">{{ $s->amount_home }} {{ $group->home_currency }}</td>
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
        </div></div>
</x-app-layout>
