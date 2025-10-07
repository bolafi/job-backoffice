@php
    $isAdmin = auth()->user()->role == 'admin';
    $isCompanyOwner = auth()->user()->role == 'company-owner';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__('JobVacancies')}} {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <!-- add Success message -->
        <x-toast-notification />
        <div class="flex justify-end items-center space-x-4">
            @if (request()->input('archived') == 'true')
                <!-- Active -->
                <a href="{{ route('job-vacancies.index') }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Active Companies
                </a>
            @else
                <!-- Archived -->
                <a href="{{ route('job-vacancies.index', ['archived' => 'true']) }}"
                    class="inline-flex mb-4 px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Archived Companies
                </a>
            @endif


            <!-- Add Job Vacancy Button -->
            <a href="{{ route('job-vacancies.create') }}"
                class="inline-flex mb-4 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Add Job Vacancy
            </a>
        </div>


        <!-- Job Vancancies Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr>

                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Title</th>
                    @if ($isAdmin)
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Company</th>
                    @endif
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Location</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Salary</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobVacancies as $jobVacancy)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            @if (request()->input('archived') == 'true')
                                <span class="text-gray-500">{{ $jobVacancy->title }}</span>
                            @else
                                <a href="{{ route('job-vacancies.show', $jobVacancy->id) }}"
                                    class="text-blue-500 hover:text-blue-700 underline">{{ $jobVacancy->title  }}
                                </a>
                            @endif
                        </td>
                        @if ($isAdmin)
                            <td class="px-6 py-4 text-gray-800">{{ $jobVacancy->company->name }}</td>
                        @endif
                        <td class="px-6 py-4 text-gray-800">{{ $jobVacancy->location }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $jobVacancy->type }}</td>
                        <td class="px-6 py-4 text-gray-800">${{ number_format($jobVacancy->salary, 2) }}</td>
                        <td>
                            <div class="flex space-x-4 px-6 py-4">
                                @if (request()->input('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('job-vacancies.restore', $jobVacancy->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-blue-500 hover:text-blue-700 focus:outline-none">🔄
                                            Restore</button>
                                    </form>
                                @else
                                    <!-- Edit Button -->
                                    <a href="{{ route('job-vacancies.edit', $jobVacancy->id) }}"
                                        class="text-blue-500 hover:text-blue-700">✍️ Edit
                                    </a>
                                    <!-- Archive Button -->
                                    <form action="{{ route('job-vacancies.destroy', $jobVacancy->id) }}" method="POST">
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
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">No companies found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- add pagination -->
        <div class="mt-4">
            {{ $jobVacancies->links() }}
        </div>
    </div>


</x-app-layout>