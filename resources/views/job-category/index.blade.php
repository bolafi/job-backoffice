<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Categories {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <!-- add Success message -->
        <x-toast-notification />
        <div class="flex justify-end items-center space-x-4">
            @if (request()->input('archived') == 'true')
                <!-- Active -->
                <a href="{{ route('job-categories.index') }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Active Categories
                </a>
            @else
                <!-- Archived -->
                <a href="{{ route('job-categories.index', ['archived' => 'true']) }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Archived Categories
                </a>
            @endif


            <!-- Add Job Category Button -->
            <a href="{{ route('job-categories.create') }}"
                class="inline-flex mb-4 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Add Job Category
            </a>
        </div>


        <!-- Job Category Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Category Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">{{ $category->name }}</td>
                        <td>
                            <div class="flex space-x-4 px-6 py-4">
                                @if (request()->input('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('job-categories.restore', $category->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-blue-500 hover:text-blue-700 focus:outline-none">🔄
                                            Restore</button>
                                    </form>
                                @else
                                    <!-- Edit Button -->
                                    <a href="{{ route('job-categories.edit', $category->id) }}"
                                        class="text-blue-500 hover:text-blue-700">✍️ Edit
                                    </a>
                                    <!-- Archive Button -->
                                    <form action="{{ route('job-categories.destroy', $category->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 ml-4">

                                            🗃️ Archive
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">No job categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- add pagination -->
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>


</x-app-layout>