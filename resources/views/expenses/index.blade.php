<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Expenses — {{ $group->name }}</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status')) <div class="mb-4 text-green-700 dark:text-green-300">{{ session('status') }}</div> @endif
                    <div class="mb-4 space-x-3">
                        <a href="{{ route('groups.expenses.create', $group) }}" class="px-3 py-2 bg-blue-600 text-white rounded">Add expense</a>
                        <a href="{{ route('groups.show', $group) }}" class="text-blue-600 hover:underline">Back to group</a>
                    </div>
                    @if($expenses->isEmpty())
                        <p>No expenses yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-3 py-2">Paid at</th>
                                    <th class="px-3 py-2">Name</th>
                                    <th class="px-3 py-2">Amount</th>
                                    <th class="px-3 py-2">Home total</th>
                                    <th class="px-3 py-2">Type</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($expenses as $e)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
                                        <td class="px-3 py-2">{{ $e->paid_at }}</td>
                                        <td class="px-3 py-2">{{ $e->name }}</td>
                                        <td class="px-3 py-2">{{ $e->amount }} {{ $e->currency }}</td>
                                        <td class="px-3 py-2">{{ $e->amount_home }} {{ $group->home_currency }}</td>
                                        <td class="px-3 py-2">{{ ucfirst($e->type) }}</td>
                                        <td class="px-3 py-2">
                                            <a class="text-blue-600 hover:underline" href="{{ route('groups.expenses.show', [$group, $e]) }}">Show</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">{{ $expenses->links() }}</div>
                    @endif
                </div>
            </div>
        </div></div>
</x-app-layout>
