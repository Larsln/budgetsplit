<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Create cash box — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="post" action="{{ route('groups.cash-boxes.store', $group) }}" class="space-y-4">
                        @include('cash_boxes._form', ['submitText' => 'Create'])
                    </form>

                    <div class="mt-4">
                        <a href="{{ route('groups.cash-boxes.index', $group) }}" class="text-blue-600 hover:underline">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
