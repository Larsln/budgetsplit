<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit cash box #{{ $cashBox->currency }} — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="post" action="{{ route('groups.cash-boxes.update', [$group, $cashBox]) }}" class="space-y-4">
                        @method('PUT')
                        @include('cash_boxes._form', ['submitText' => 'Update', 'cashBox' => $cashBox])
                    </form>

                    <div class="mt-4">
                        <a href="{{ route('groups.cash-boxes.show', [$group, $cashBox]) }}" class="text-blue-600 hover:underline">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

