@csrf

<div>
    <label class="block mb-1">Group name</label>
    <input type="text" name="name"
           value="{{ old('name', $group->name ?? '') }}"
           class="w-full rounded border-gray-300 dark:border-gray-700
                bg-white dark:bg-gray-900
                text-gray-900 dark:text-gray-100
                placeholder-gray-400 dark:placeholder-gray-500">
    @error('name')
    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
    @enderror
</div>

<div>
    <label class="block mb-1">Home currency (ISO 4217)</label>
    <input type="text" name="home_currency" maxlength="3"
           value="{{ old('home_currency', $group->home_currency ?? '') }}"
           class="w-48 rounded border-gray-300 dark:border-gray-700
                bg-white dark:bg-gray-900
                text-gray-900 dark:text-gray-100
                placeholder-gray-400 dark:placeholder-gray-500">
    @error('home_currency')
    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
    @enderror
</div>

<hr class="my-4 border-gray-200 dark:border-gray-700">

<p class="font-semibold mb-2">Select members</p>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
    @foreach ($users as $user)
        @php
            $checked = false;
            if (isset($selected)) {
              $checked = in_array($user->id, old('member_ids', $selected));
            } else {
              $checked = in_array($user->id, old('member_ids', []));
            }
        @endphp
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="member_ids[]" value="{{ $user->id }}" {{ $checked ? 'checked' : '' }}
            class="rounded border-gray-300 dark:border-gray-700">
            <span>{{ $user->name }} <span class="text-xs text-gray-500">(#{{ $user->id }})</span></span>
        </label>
    @endforeach
</div>
@error('member_ids') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
@error('member_ids.*') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror

<div class="mt-6">
    <button type="submit"
            class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        {{ $submitText ?? 'Save' }}
    </button>
</div>
