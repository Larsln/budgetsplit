<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Your groups
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700 dark:text-green-300">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mb-4">
                        <a href="{{ route('groups.create') }}"
                           class="inline-block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Create group
                        </a>
                    </div>

                    @if ($groups->isEmpty())
                        <p>No groups yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left border border-gray-200 dark:border-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-3 py-2">Name</th>
                                    <th class="px-3 py-2">Home currency</th>
                                    <th class="px-3 py-2">Members</th>
                                    <th class="px-3 py-2">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($groups as $group)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
                                        <td class="px-3 py-2">{{ $group->name }}</td>
                                        <td class="px-3 py-2">{{ $group->home_currency }}</td>
                                        <td class="px-3 py-2">{{ $group->users_count ?? $group->users()->count() }}</td>
                                        <td class="px-3 py-2 space-x-2">
                                            <a class="text-blue-600 hover:underline" href="{{ route('groups.show', $group) }}">Show</a>
                                            @can('update', $group)
                                                <a class="text-blue-600 hover:underline" href="{{ route('groups.edit', $group) }}">Edit</a>
                                            @endcan
                                            @can('delete', $group)
                                                <form action="{{ route('groups.destroy', $group) }}" method="post" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button class="text-red-600 hover:underline" onclick="return confirm('Delete group?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if(method_exists($groups, 'links'))
                            <div class="mt-4">
                                {{ $groups->links() }}
                            </div>
                        @endif
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
