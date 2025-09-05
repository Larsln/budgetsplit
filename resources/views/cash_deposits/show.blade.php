<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Deposit #{{ $deposit->id }} — {{ $cash_box->currency }} ({{ $group->name }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700 dark:text-green-300">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($deposit->is_canceled)
                        <div class="mb-4 text-sm text-yellow-700 dark:text-yellow-300">
                            This deposit is canceled.
                        </div>
                    @endif

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <dt class="font-semibold">Foreign amount</dt>
                            <dd>{{ $deposit->foreign_amount }} {{ $cash_box->currency }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Fee</dt>
                            <dd>{{ $deposit->fee_amount }} {{ $cash_box->currency }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Source amount</dt>
                            <dd>{{ $deposit->source_amount }} {{ $deposit->source_currency }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Cash value (home)</dt>
                            <dd>{{ $deposit->cash_amount_home }} {{ $group->home_currency }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">User</dt>
                            <dd>{{ optional($deposit->user)->name ?? 'n/a' }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Created at</dt>
                            <dd>{{ $deposit->created_at }}</dd>
                        </div>
                        @if($deposit->voided_at)
                            <div>
                                <dt class="font-semibold">Canceled at</dt>
                                <dd>{{ $deposit->voided_at }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-6 space-x-3">
                        @if(!$deposit->is_canceled)
                            <form action="{{ route('groups.cash-boxes.deposits.destroy', [$group, $cash_box, $deposit->id]) }}"
                                  method="post" class="inline">
                                @csrf @method('DELETE')
                                <button class="px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700"
                                        onclick="return confirm('Cancel this deposit?')">
                                    Delete
                                </button>
                            </form>
                        @else
                            <span class="text-gray-500">(canceled)</span>
                        @endif

                        <a class="text-blue-600 hover:underline"
                           href="{{ route('groups.cash-boxes.deposits.index', [$group, $cash_box]) }}">
                            Back to deposits
                        </a>
                        <a class="text-blue-600 hover:underline"
                           href="{{ route('groups.cash-boxes.show', [$group, $cash_box]) }}">
                            Back to cash box
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
