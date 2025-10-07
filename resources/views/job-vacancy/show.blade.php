<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__($jobVacancy->title)}}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <toast-notification />
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('job-vacancies.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                &larr; Back
            </a>
        </div>
        <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
            <!-- Job Vancancy Details -->
            <div>
                <h3 class="text-lg font-bold">Job Vancancy Information</h3>
                <p><strong>Company:</strong> {{ $jobVacancy->company->name }}</p>
                <p><strong>Location:</strong> {{ $jobVacancy->location }}</p>
                <p><strong>Type:</strong> {{ $jobVacancy->type }}</p>
                <p><strong>Salary:</strong> ${{ number_format($jobVacancy->salary, 2)  }}</p>
                <p><strong>Description:</strong> {{ $jobVacancy->description }}</p>

            </div>
            <!-- Edit and Archive Buttons -->
            <div class="flex justify-end space-x-4 mb-6">
                <!-- Edit Button -->
                <a href="{{ route('job-vacancies.edit', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 text-white rounded-md bg-blue-500 hover:bg-blue-700">
                    Edit
                </a>
                <!-- Archive Button -->
                <form action="{{ route('job-vacancies.destroy', $jobVacancy->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-white rounded-md bg-red-500 hover:bg-red-700 ml-4">
                        Archive
                    </button>
                </form>
            </div>

            <!-- Tabs Navigation -->
            <div class="mb-4">
                <ul class="flex space-x-4">

                    <li>
                        <a href="{{ route('job-vacancies.show', ['job_vacancy' => $jobVacancy->id, 'tab' => 'applications']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold 
                            {{ request('tab') == 'applications' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}">
                            Applications
                        </a>
                    </li>
                </ul>
            </div>
            <!-- Tab Content -->
            <div>

                <!-- Applications Tab -->
                <div class="{{ request('tab') == 'applications' || request('tab') == '' ? 'block' : 'hidden' }}"
                    id="applications">
                    <table class="min-w-full divide-y bg-gray-50 rounded-lg shadow ">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Applicant Name</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Job Title</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Status</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jobVacancy->jobApplications as $application)
                                <tr class="border-b">
                                    <td class="px-6 py-4 text-gray-800">{{ $application->user->name }}</td>
                                    <td class="px-6 py-4 text-gray-800">{{ $application->jobVacancy->title }}</td>
                                    <td class="px-6 py-4 text-gray-800">{{ $application->status }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('job-applications.show', $application->id) }}"
                                            class="text-blue-500 hover:text-blue-700">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-gray-500 text-center">
                                        No applications found for this job vacancy.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

</x-app-layout>