<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__('Users')}} {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <!-- add Success message -->
        <x-toast-notification />
        <div class="flex justify-end items-center space-x-4">
            @if (request()->input('archived') == 'true')
                <!-- Active -->
                <a href="{{ route('users.index') }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Active Users
                </a>
            @else
                <!-- Archived -->
                <a href="{{ route('users.index', ['archived' => 'true']) }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Archived Users
                </a>
            @endif

        </div>

        <!-- Users Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Role</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800"> {{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $user->email}}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $user->role}}</td>

                        <td>
                            <div class="flex space-x-4 px-6 py-4">
                                @if (request()->input('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('users.restore', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-blue-500 hover:text-blue-700 focus:outline-none">🔄
                                            Restore</button>
                                    </form>
                                @else
                                    <!-- If Admin don't allow edit or delete -->
                                    @if($user->role !== 'admin')
                                        <!-- Edit Button -->
                                        <a href="{{ route('users.edit', $user->id) }}" class="text-blue-500 hover:text-blue-700">✍️
                                            Edit
                                        </a>
                                        <!-- Archive Button -->
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 ml-4">

                                                🗃️ Archive
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">No Users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- add pagination -->
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>


</x-app-layout>