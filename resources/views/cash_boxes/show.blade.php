<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Cash box #{{ $cashBox->currency }} — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status')) <div class="mb-4 text-green-700 dark:text-green-300">{{ session('status') }}</div> @endif

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <dt class="font-semibold">Currency</dt>
                            <dd>{{ $cashBox->currency }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Name</dt>
                            <dd>{{ $cashBox->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Units ({{ $cashBox->currency }})</dt>
                            <dd>{{ $cashBox->foreign_currency_units }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Average rate → {{ $group->home_currency }}</dt>
                            <dd>{{ $cashBox->average_rate_to_home }}</dd>
                        </div>
                    </dl>
                        <h3 class="mt-6 mb-2 font-semibold">Deposits</h3>
                        <div class="space-x-3">
                            <a href="{{ route('groups.cash-boxes.deposits.index', [$group, $cashBox]) }}"
                               class="inline-block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                View deposits
                            </a>

                            <a href="{{ route('groups.cash-boxes.deposits.create', [$group, $cashBox]) }}"
                               class="inline-block px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Add deposit
                            </a>
                        </div>

                    <div class="mt-6 space-x-3">
                        <a class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                           href="{{ route('groups.cash-boxes.edit', [$group, $cashBox]) }}">
                            Edit
                        </a>
                        <a class="text-blue-600 hover:underline"
                           href="{{ route('groups.cash-boxes.index', $group) }}">Back to list</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
