<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Cash boxes — {{ $group->name }} ({{ $group->home_currency }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status')) <div class="mb-4 text-green-700 dark:text-green-300">{{ session('status') }}</div> @endif

                    <div class="mb-4">
                        <a href="{{ route('groups.cash-boxes.create', $group) }}"
                           class="inline-block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Create cash box
                        </a>
                        <a href="{{ route('groups.show', $group) }}" class="ml-3 text-blue-600 hover:underline">Back to group</a>
                    </div>

                    @if($cashBoxes->isEmpty())
                        <p>No cash boxes yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-3 py-2">Currency</th>
                                    <th class="px-3 py-2">Name</th>
                                    <th class="px-3 py-2">Units</th>
                                    <th class="px-3 py-2">Average rate → home</th>
                                    <th class="px-3 py-2">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($cashBoxes as $box)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
s                                        <td class="px-3 py-2">{{ $box->currency }}</td>
                                        <td class="px-3 py-2">{{ $box->name }}</td>
                                        <td class="px-3 py-2">{{ $box->foreign_currency_units }}</td>
                                        <td class="px-3 py-2">{{ $box->average_rate_to_home }}</td>
                                        <td class="px-3 py-2 space-x-2">
                                            <a class="text-blue-600 hover:underline" href="{{ route('groups.cash-boxes.show', [$group, $box]) }}">Show</a>
                                            <a class="text-blue-600 hover:underline" href="{{ route('groups.cash-boxes.edit', [$group, $box]) }}">Edit</a>
                                            <form action="{{ route('groups.cash-boxes.destroy', [$group, $box]) }}" method="post" class="inline">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline" onclick="return confirm('Delete cash box?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

