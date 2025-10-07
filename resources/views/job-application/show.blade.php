<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__($jobApplication->user->name . ' | Applied to ' . $jobApplication->jobVacancy->title)}}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <toast-notification />
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('job-applications.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                &larr; Back
            </a>
        </div>
        <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
            <!-- Job Applications Details -->
            <div>
                <h3 class="text-lg font-bold">Application Details</h3>
                <p><strong>Applicant:</strong> {{ $jobApplication->user->name}}</p>
                <p><strong>Job Vancancy:</strong> {{ $jobApplication->jobVacancy->title }}</p>
                <p><strong>Company:</strong> {{ $jobApplication->jobVacancy->company->name }}</p>
                <p><strong>Status:</strong> <x-status jobApplication="{{ $jobApplication->status }}">
                        {{ $jobApplication->status }}
                    </x-status></p>
                <p><strong>Resume:</strong>
                    <a href="{{ $jobApplication->resume->fileUri }}" target="_blank"
                        class="text-blue-500 hover:text-blue-700 underline">{{ $jobApplication->resume->fileUri }}
                    </a>
                </p>
            </div>
            <!-- Edit and Archive Buttons -->
            <div class="flex justify-end space-x-4 mb-6">
                <!-- Edit Button -->
                <a href="{{ route('job-applications.edit', ['job_application' => $jobApplication->id, 'redirectToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 text-white rounded-md bg-blue-500 hover:bg-blue-700">
                    Edit
                </a>
                <!-- Archive Button -->
                <form action="{{ route('job-applications.destroy', $jobApplication->id) }}" method="POST">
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
                        <a href="{{ route('job-applications.show', ['job_application' => $jobApplication->id, 'tab' => 'resumes']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold 
                            {{ request('tab') == 'resumes' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}">
                            Resume
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('job-applications.show', ['job_application' => $jobApplication->id, 'tab' => 'aiFeedback']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold 
                            {{ request('tab') == 'aiFeedback' ? 'border-b-2 border-blue-500' : '' }}">
                            AI Feedback
                        </a>
                    </li>
                </ul>
            </div>
            <!-- Tab Content -->
            <div>
                <!-- Resume Tab -->
                <div class="{{ request('tab') == 'resumes' || request('tab') == '' ? 'block' : 'hidden' }}"
                    id="resumes">
                    <table class="min-w-full divide-y bg-gray-50 rounded-lg shadow ">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Summary</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Skills</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Experience</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Education</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->resume->summary }}</td>
                                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->resume->skills }}</td>
                                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->resume->experience }}</td>
                                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->resume->education }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- AI Feedback Tab -->
                <div class="{{ request('tab') == 'aiFeedback' || request('tab') == '' ? 'block' : 'hidden' }}"
                    id="aiFeedback">
                    <table class="min-w-full divide-y bg-gray-50 rounded-lg shadow ">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">AI Score</th>
                                <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->aiGeneratedScore }}</td>
                                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->aiGeneratedFeedback }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

</x-app-layout>