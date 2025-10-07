<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job Vacancy') }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">

        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form
                action="{{ route('job-vacancies.update', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => request()->query('redirectToList')])}}"
                method="POST" class="space-y-4">

                @csrf
                @method('PUT')
                <!-- Job Vacancy Details -->
                <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold">Job Vacancy Details</h3>
                    <p class="text-sm mb-2"> Edit the Job Vacancy Details</p>

                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $jobVacancy->title) }}"
                            class="{{ $errors->has('title') ? 'outline-red-500 outline outline-1' : '' }}  mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('title')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                        <input type="text" name="location" id="location"
                            value="{{ old('location', $jobVacancy->location) }}"
                            class="{{ $errors->has('location') ? 'outline-red-500 outline outline-1' : '' }}  mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('location')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="salary" class="block text-sm font-medium text-gray-700">Expected Salary
                            (USD)</label>
                        <input type="number" name="salary" id="salary" value="{{ old('salary', $jobVacancy->salary) }}"
                            class="{{ $errors->has('salary') ? 'outline-red-500 outline outline-1' : '' }}  mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('salary')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="type" id="type"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="Full-Time" {{ old('type', $jobVacancy->type) == 'Full-Time' ? 'selected' : '' }}>
                                Full-Time
                            </option>
                            <option value="Contract" {{ old('type', $jobVacancy->type) == 'Contract' ? 'selected' : '' }}>
                                Contract</option>
                            <option value="Remote" {{ old('type', $jobVacancy->type) == 'Remote' ? 'selected' : '' }}>
                                Remote</option>
                            <option value="Hybrid" {{ old('type', $jobVacancy->type) == 'Hybrid' ? 'selected' : '' }}>
                                Hybrid</option>
                        </select>
                        @error('name')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Company Select Dropdown -->
                    <div class="mb-4">
                        <label for="companyId" class="block text-sm font-medium text-gray-700">Company</label>
                        <select name="companyId" id="companyId"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ old('companyId', $jobVacancy->companyId) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>

                            @endforeach
                        </select>
                        @error('companyId')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Job Category select Dropdown -->
                    <div class="mb-4">
                        <label for="jobCategoryId" class="block text-sm font-medium text-gray-700">Job Category</label>
                        <select name="jobCategoryId" id="jobCategoryId"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($jobCategories as $jobCategory)
                                <option value="{{ $jobCategory->id }}" {{ old('jobCategoryId', $jobVacancy->jobCategoryId) == $jobCategory->id ? 'selected' : '' }}>
                                    {{ $jobCategory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('jobCategoryId')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Job Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Job Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="{{ $errors->has('description') ? 'outline-red-500 outline outline-1' : '' }}  mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            {{ old('description', $jobVacancy->description) }}
                        </textarea>
                        @error('description')
                            <span class="mt-2 text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Update Job Vacancy
                        </button>
                        <a href="{{ route('job-vacancies.index') }}"
                            class="inline-flex px-4 py-2 bg-gray-200 text-gray-500 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                    </div>
            </form>
        </div>
    </div>
</x-app-layout>