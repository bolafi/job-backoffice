@php
    $isAdmin = auth()->user()->role == 'admin';
    $isCompanyOwner = auth()->user()->role == 'company-owner';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__($company->name)}}
        </h2>
    </x-slot>

    <toast-notification />
    <div class="overflow-x-auto p-6">

        <!-- Back Button -->
        @if ($isAdmin)
            <div class="mb-6">
                <a href="{{ route('companies.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                    &larr; Back
                </a>
            </div>
        @endif

        <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
            <!-- Company Details -->
            <div>
                <h3 class="text-lg font-bold">Company Information</h3>
                <p><strong>Name:</strong> {{ $company->owner->name }}</p>
                <p><strong>Email:</strong> {{ $company->owner->email }}</p>
                <p><strong>Address:</strong> {{ $company->address }}</p>
                <p><strong>Industry:</strong> {{ $company->industry }}</p>
                <p><strong>Website:</strong>
                    <a href="{{ $company->website }}" target="_blank"
                        class="text-blue-500 hover:text-blue-700 underline">{{ $company->website }}
                    </a>
                </p>
            </div>
            <!-- Edit and Archive Buttons -->
            <div class="flex justify-end space-x-4 mb-6">
                <!-- Edit Button -->
                @if ($isCompanyOwner)
                    <a href="{{ route('my-company.edit') }}"
                        class="inline-flex items-center px-4 py-2 text-white rounded-md bg-blue-500 hover:bg-blue-700">
                        Edit
                    </a>
                @else
                    <a href="{{ route('companies.edit', ['company' => $company->id, 'redirectToList' => 'false']) }}"
                        class="inline-flex items-center px-4 py-2 text-white rounded-md bg-blue-500 hover:bg-blue-700">
                        Edit
                    </a>
                @endif

                @if ($isAdmin)
                    <!-- Archive Button -->
                    <form action="{{ route('companies.destroy', $company->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 text-white rounded-md bg-red-500 hover:bg-red-700 ml-4">
                            Archive
                        </button>
                    </form>

                @endif
            </div>

            @if ($isAdmin)
                <!-- Tabs Navigation -->
                <div class="mb-4">
                    <ul class="flex space-x-4">
                        <li>
                            <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'jobs']) }}"
                                class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'jobs' ? 'border-b-2 border-blue-500' : '' }}">Jobs</a>
                        </li>
                        <li>
                            <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'applications']) }}"
                                class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'applications' ? 'border-b-2 border-blue-500' : '' }}">Applications</a>
                        </li>
                    </ul>
                </div>
                <!-- Tab Content -->
                <div>
                    <!-- Jobs Tab -->
                    <div class="{{ request('tab') == 'jobs' || request('tab') == '' ? 'block' : 'hidden' }}" id="jobs">

                        <table class="min-w-full divide-y bg-gray-50 rounded-lg shadow ">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Title</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Type</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Location</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Action</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($company->jobVacancies as $job)
                                    <tr class="border-b">
                                        <td class="px-6 py-4 text-gray-800">{{ $job->title }}</td>
                                        <td class="px-6 py-4 text-gray-800">{{ $job->type }}</td>
                                        <td class="px-6 py-4 text-gray-800">{{ $job->location }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('job-vacancies.show', $job->id) }}"
                                                class="text-blue-500 hover:text-blue-700">View</a>
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    <!-- Applications Tab -->
                    <div class="{{ request('tab') == 'applications' ? 'block' : 'hidden' }}" id="applications">
                        <table class="min-w-full divide-y bg-gray-50 rounded-lg shadow ">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Application</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Job Title</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Status</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Action</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($company->JobApplications as $application)
                                    <tr class="border-b">
                                        <td class="px-6 py-4 text-gray-800">{{ $application->user->name }}</td>
                                        <td class="px-6 py-4 text-gray-800">{{ $application->jobVacancy->title }}</td>
                                        <td class="px-6 py-4 text-gray-800">{{ $application->status }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('job-applications.show', $application->id) }}"
                                                class="text-blue-500 hover:text-blue-700">View</a>
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            @endif
        </div>

</x-app-layout>