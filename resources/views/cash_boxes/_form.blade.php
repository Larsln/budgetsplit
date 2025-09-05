@csrf

<div>
    <label class="block mb-1">Currency (ISO 4217)</label>
    <input type="text" name="currency" maxlength="3"
           value="{{ old('currency', $cashBox->currency ?? '') }}"
           class="w-48 rounded border-gray-300 dark:border-gray-700
                bg-white dark:bg-gray-900
                text-gray-900 dark:text-gray-100
                placeholder-gray-400 dark:placeholder-gray-500">
    @error('currency') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
</div>

<div class="mt-3">
    <label class="block mb-1">Name (optional)</label>
    <input type="text" name="name"
           value="{{ old('name', $cashBox->name ?? '') }}"
           class="w-full rounded border-gray-300 dark:border-gray-700
                bg-white dark:bg-gray-900
                text-gray-900 dark:text-gray-100
                placeholder-gray-400 dark:placeholder-gray-500">
    @error('name') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
</div>

<div class="mt-6">
    <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        {{ $submitText ?? 'Save' }}
    </button>
</div>
