<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Deposits — {{ $cash_box->currency }} ({{ $group->name }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700 dark:text-green-300">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mb-4 space-x-3">
                        <a href="{{ route('groups.cash-boxes.deposits.create', [$group, $cash_box]) }}"
                           class="inline-block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Add deposit
                        </a>
                        <a href="{{ route('groups.cash-boxes.show', [$group, $cash_box]) }}"
                           class="text-blue-600 hover:underline">Back to cash box</a>
                    </div>

                    @if($deposits->isEmpty())
                        <p>No deposits yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-3 py-2">ID</th>
                                    <th class="px-3 py-2">Foreign ({{ $cash_box->currency }})</th>
                                    <th class="px-3 py-2">Fee ({{ $cash_box->currency }})</th>
                                    <th class="px-3 py-2">Source ({{ $group->home_currency }})</th>
                                    <th class="px-3 py-2">Cash value (home)</th>
                                    <th class="px-3 py-2">User</th>
                                    <th class="px-3 py-2">Created</th>
                                    <th class="px-3 py-2">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($deposits as $d)
                                    <tr class="border-t border-gray-200 dark:border-gray-700 {{ $d->is_canceled ? 'opacity-60' : '' }}">
                                        <td class="px-3 py-2">{{ $d->id }}</td>
                                        <td class="px-3 py-2">{{ $d->foreign_amount }}</td>
                                        <td class="px-3 py-2">{{ $d->fee_amount }}</td>
                                        <td class="px-3 py-2">{{ $d->source_amount }} {{ $d->source_currency }}</td>
                                        <td class="px-3 py-2">{{ $d->cash_amount_home }} {{ $group->home_currency }}</td>
                                        <td class="px-3 py-2">{{ optional($d->user)->name ?? 'n/a' }}</td>
                                        <td class="px-3 py-2">{{ $d->created_at }}</td>
                                        <td class="px-3 py-2">
                                            <a class="text-blue-600 hover:underline"
                                               href="{{ route('groups.cash-boxes.deposits.show', [$group, $cash_box, $d->id]) }}">
                                                Show
                                            </a>

                                            @if(!$d->is_canceled)
                                                <form action="{{ route('groups.cash-boxes.deposits.destroy', [$group, $cash_box, $d->id]) }}"
                                                      method="post" class="inline ml-2">
                                                    @csrf @method('DELETE')
                                                    <button class="text-red-600 hover:underline"
                                                            onclick="return confirm('Cancel this deposit?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="ml-2 text-gray-500">(canceled)</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $deposits->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
