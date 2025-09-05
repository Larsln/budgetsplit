<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Add settlement — {{ $group->name }}</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="post" action="{{ route('groups.settlements.store', $group) }}" class="space-y-4">@csrf
                        <div>
                            <label class="block mb-1">From user</label>
                            <select name="from_user_id" class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                                @foreach($group->users()->orderBy('name')->get() as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                            @error('from_user_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">To user</label>
                            <select name="to_user_id" class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                                @foreach($group->users()->orderBy('name')->get() as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                            @error('to_user_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Amount ({{ $group->home_currency }})</label>
                            <input name="amount_home" type="number" step="0.01" min="0" class="w-48 rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                            @error('amount_home') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Method (optional)</label>
                            <input name="method" class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                            @error('method') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Paid at (optional)</label>
                            <input name="paid_at" type="datetime-local" class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                            @error('paid_at') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Note (optional)</label>
                            <textarea name="note" rows="3" class="w-full rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100"></textarea>
                            @error('note') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>

                        <div class="pt-2">
                            <button class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save settlement</button>
                            <a href="{{ route('groups.settlements.index', $group) }}" class="ml-3 text-blue-600 hover:underline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div></div>
</x-app-layout>
