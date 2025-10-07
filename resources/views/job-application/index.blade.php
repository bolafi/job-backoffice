@php
    $isAdmin = auth()->user()->role == 'admin';
    $isCompanyOwner = auth()->user()->role == 'company-owner';
@endphp
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__('Job Applications')}} {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <!-- add Success message -->
        <x-toast-notification />
        <div class="flex justify-end items-center space-x-4">
            @if (request()->input('archived') == 'true')
                <!-- Active -->
                <a href="{{ route('job-applications.index') }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Active Job Applications
                </a>
            @else
                <!-- Archived -->
                <a href="{{ route('job-applications.index', ['archived' => 'true']) }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Archived Job Applications
                </a>
            @endif

        </div>

        <!-- Job Vancancies Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr>

                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Applicant Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Position (Job Vacancy)</th>
                    @if ($isAdmin)
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Company</th>
                    @endif
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobApplications as $jobApplication)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            @if (request()->input('archived') == 'true')
                                <span class="text-gray-500">{{ $jobApplication->user->name }}</span>
                            @else
                                <a href="{{ route('job-applications.show', $jobApplication->id) }}"
                                    class="text-blue-500 hover:text-blue-700 underline">{{ $jobApplication->user->name   }}
                                </a>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-800">{{ $jobApplication->jobVacancy?->title ?? 'N/A' }}</td>
                        @if ($isAdmin)
                            <td class="px-6 py-4 text-gray-800">{{ $jobApplication->jobVacancy?->company?->name ?? 'N/A' }}</td>
                        @endif
                        <td>
                            <x-status jobApplication="{{ $jobApplication->status }}">
                                {{ $jobApplication->status }}
                            </x-status>
                        </td>
                        <td>
                            <div class="flex space-x-4 px-6 py-4">
                                @if (request()->input('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('job-applications.restore', $jobApplication->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-blue-500 hover:text-blue-700 focus:outline-none">🔄
                                            Restore</button>
                                    </form>
                                @else
                                    <!-- Edit Button -->
                                    <a href="{{ route('job-applications.edit', $jobApplication->id) }}"
                                        class="text-blue-500 hover:text-blue-700">✍️ Edit
                                    </a>
                                    <!-- Archive Button -->
                                    <form action="{{ route('job-applications.destroy', $jobApplication->id) }}" method="POST">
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
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">No Job Applications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- add pagination -->
        <div class="mt-4">
            {{ $jobApplications->links() }}
        </div>
    </div>


</x-app-layout>