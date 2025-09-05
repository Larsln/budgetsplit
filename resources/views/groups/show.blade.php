<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $group->name }}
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

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <dt class="font-semibold">Name</dt>
                            <dd>{{ $group->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Home currency</dt>
                            <dd>{{ $group->home_currency }}</dd>
                        </div>
                    </dl>

                    <h3 class="mt-6 mb-2 font-semibold">Members</h3>
                    @if($group->users->isEmpty())
                        <p>No members.</p>
                    @else
                        <ul class="list-disc ml-6">
                            @foreach ($group->users as $user)
                                <li>{{ $user->name }} (id: {{ $user->id }})</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-6 space-x-3">
                        @can('update', $group)
                            <a class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                               href="{{ route('groups.edit', $group) }}">
                                Edit
                            </a>
                        @endcan
                    </div>
                    <div class="mt-6 space-x-3">
                        <h3 class="font-semibold mb-2 text-gray-800 dark:text-gray-200">Cash boxes</h3>
                        <a class="inline-block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                           href="{{ route('groups.cash-boxes.index', $group) }}">
                            Manage cash boxes
                        </a>
                    </div>
                        <h3 class="mt-8 mb-2 font-semibold">Expenses</h3>
                        <div class="space-x-3">
                            <a href="{{ route('groups.expenses.index', $group) }}" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">View expenses</a>
                            <a href="{{ route('groups.expenses.create', $group) }}" class="px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add expense</a>
                        </div>

                        <h3 class="mt-8 mb-2 font-semibold">Settlements</h3>
                        <div class="space-x-3">
                            <a href="{{ route('groups.settlements.index', $group) }}" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">View settlements</a>
                            <a href="{{ route('groups.settlements.create', $group) }}" class="px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add settlement</a>
                        </div>
                    <div class="mt-6 space-x-3">
                        <a class="text-blue-600 hover:underline" href="{{ route('groups.index') }}">Back to list</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
