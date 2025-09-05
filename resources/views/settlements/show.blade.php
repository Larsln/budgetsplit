<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Settlement #{{ $settlement->id }} — {{ $group->name }}</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status')) <div class="mb-4 text-green-700 dark:text-green-300">{{ session('status') }}</div> @endif

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div><dt class="font-semibold">From</dt><dd>{{ optional($settlement->fromUser)->name ?? 'User #'.$settlement->from_user_id }}</dd></div>
                        <div><dt class="font-semibold">To</dt><dd>{{ optional($settlement->toUser)->name ?? 'User #'.$settlement->to_user_id }}</dd></div>
                        <div><dt class="font-semibold">Amount</dt><dd>{{ $settlement->amount_home }} {{ $group->home_currency }}</dd></div>
                        <div><dt class="font-semibold">Method</dt><dd>{{ $settlement->method ?? '—' }}</dd></div>
                        <div><dt class="font-semibold">Paid at</dt><dd>{{ $settlement->paid_at ?? '—' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="font-semibold">Note</dt><dd>{{ $settlement->note ?? '—' }}</dd></div>
                    </dl>

                    <div class="mt-6">
                        <a class="text-blue-600 hover:underline" href="{{ route('groups.settlements.index', $group) }}">Back to settlements</a>
                    </div>
                </div>
            </div>
        </div></div>
</x-app-layout>
