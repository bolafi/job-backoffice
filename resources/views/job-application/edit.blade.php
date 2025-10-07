<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Applicant Status') }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form
                action="{{ route('job-applications.update', ['job_application' => $jobApplication->id, 'redirectToList' => request()->query('redirectToList')])}}"
                method="POST" class="space-y-4">

                @csrf
                @method('PUT')

                <!-- Job Application Details -->
                <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold">Job Vacancy Details</h3>
                    <p class="text-sm mb-2"> Edit the Job Vacancy Details</p>

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Applicant Name</label>
                        <span>{{$jobApplication->user->name  }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Job Vacancy</label>
                        <span>{{$jobApplication->jobVacancy->title }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Company</label>
                        <span>{{$jobApplication->jobVacancy->company->name}}</span>
                    </div>

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">AI Generated Score</label>
                        <span>{{$jobApplication->aiGeneratedScore}}</span>
                    </div>

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">AI Generated Feedback</label>
                        <span>{{$jobApplication->aiGeneratedFeedback}}</span>
                    </div>


                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="status"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="pending" {{ old('status', $jobApplication->status) == 'pending' ? 'selected' : '' }}>
                                Pending - Under Review
                            </option>
                            <option value="rejected" {{ old('status', $jobApplication->status) == 'rejected' ? 'selected' : '' }}>
                                Rejected - Disqualified
                            </option>
                            <option value="accepted" {{ old('status', $jobApplication->status) == 'accepted' ? 'selected' : '' }}>
                                Accepted - Qualified
                            </option>

                        </select>
                        @error('name')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Update Applicant Status
                        </button>
                        <a href="{{ route('job-applications.index') }}"
                            class="inline-flex px-4 py-2 bg-gray-200 text-gray-500 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                    </div>
            </form>
        </div>
    </div>
</x-app-layout>