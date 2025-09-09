<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Add deposit — {{ $cash_box->currency }} ({{ $group->name }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form method="post" action="{{ route('groups.cash-boxes.deposits.store', [$group, $cash_box]) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block mb-1">User</label>
                            <select name="user_id"
                                    class="w-64 rounded border-gray-300 dark:border-gray-700
                   bg-white dark:bg-gray-900
                   text-gray-900 dark:text-gray-100">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Foreign amount ({{ $cash_box->currency }})</label>
                            <input name="foreign_amount" type="number" step="0.0001" min="0"
                                   value="{{ old('foreign_amount') }}"
                                   class="w-64 rounded border-gray-300 dark:border-gray-700
                            bg-white dark:bg-gray-900
                            text-gray-900 dark:text-gray-100
                            placeholder-gray-400 dark:placeholder-gray-500">
                            @error('foreign_amount') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Fee ({{ $cash_box->currency }})</label>
                            <input name="fee_amount" type="number" step="0.0001" min="0"
                                   value="{{ old('fee_amount', 0) }}"
                                   class="w-64 rounded border-gray-300 dark:border-gray-700
                            bg-white dark:bg-gray-900
                            text-gray-900 dark:text-gray-100
                            placeholder-gray-400 dark:placeholder-gray-500">
                            @error('fee_amount') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Source currency</label>
                            <input name="source_currency" type="text" maxlength="3"
                                   value="{{ old('source_currency', $group->home_currency) }}"
                                   class="w-32 rounded border-gray-300 dark:border-gray-700
                            bg-white dark:bg-gray-900
                            text-gray-900 dark:text-gray-100
                            placeholder-gray-400 dark:placeholder-gray-500">
                            @error('source_currency') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Source amount ({{ $group->home_currency }})</label>
                            <input name="source_amount" type="number" step="0.01" min="0"
                                   value="{{ old('source_amount') }}"
                                   class="w-64 rounded border-gray-300 dark:border-gray-700
                            bg-white dark:bg-gray-900
                            text-gray-900 dark:text-gray-100
                            placeholder-gray-400 dark:placeholder-gray-500">
                            @error('source_amount') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">Note (optional)</label>
                            <textarea name="note" rows="3"
                                      class="w-full rounded border-gray-300 dark:border-gray-700
                               bg-white dark:bg-gray-900
                               text-gray-900 dark:text-gray-100
                               placeholder-gray-400 dark:placeholder-gray-500">{{ old('note') }}</textarea>
                            @error('note') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Save deposit
                            </button>
                            <a href="{{ route('groups.cash-boxes.deposits.index', [$group, $cash_box]) }}"
                               class="ml-3 text-blue-600 hover:underline">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
