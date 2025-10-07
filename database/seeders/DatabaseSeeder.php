<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Queue\Jobs\Job;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed the root admin
        User::firstOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'email_verified_at' => now(), // Ensure the email is verified
        ]);

        // Seed Data to test with {data files provided in the project}
        $jobData = json_decode(file_get_contents(database_path('data/job_data.json')), true);
        $jobApplications = json_decode(file_get_contents(database_path('data/job_applications.json')), true);

        // Create Job Categories
        foreach ($jobData['jobCategories'] as $category) {
            JobCategory::firstOrCreate([
                'name' => $category,
            ]);
        }

        // Create Companies
        foreach ($jobData['companies'] as $company) {
            // Create Company Owner
            $companyOwner = User::firstOrCreate([
                'email' => fake()->unique()->safeEmail(), // Use a fake email for demo purposes
            ], [
                'name' => fake()->name(),
                'password' => Hash::make('12345678'), // Default password for demo purposes
                'role' => 'company-owner',
                'email_verified_at' => now(), // Ensure the email is verified
            ]);

            Company::firstOrCreate([
                'name' => $company['name'],
            ], [
                'address' => $company['address'],
                'industry' => $company['industry'],
                'website' => $company['website'],
                'ownerId' => $companyOwner->id,
            ]);
        }

        // Create Job Vacancies
        foreach ($jobData['jobVacancies'] as $job) {
            // Get the created company
            $company = Company::where('name', $job['company'])->firstOrFail();
            // Get the category ID
            $jobCategory = JobCategory::where('name', $job['category'])->firstOrFail();
            JobVacancy::firstOrCreate([
                'title' => $job['title'],
                'companyId' => $company->id,
            ], [
                'description' => $job['description'],
                'location' => $job['location'],
                'salary' => $job['salary'],
                'type' => $job['type'],
                'jobCategoryId' => $jobCategory->id,
            ]);
        }

        // Create Job Applications
        foreach ($jobApplications['jobApplications'] as $application) {
            // Get random job vacancy
            $jobVacancy = JobVacancy::inRandomOrder()->first();

            // Create applicant (job-seeker)
            $applicant = User::firstOrCreate([
                'email' => fake()->unique()->safeEmail(),
            ], [
                'name' => fake()->name(),
                'password' => Hash::make('12121212'),
                'role' => 'job-seeker',
                'email_verified_at' => now()
            ]);

            // create resume
            $resume = Resume::create([
                'userId' => $applicant->id,
                'fileUri' => $application['resume']['fileUri'],
                'filename' => $application['resume']['filename'],
                'contactDetails' => $application['resume']['contactDetails'],
                'summary' => $application['resume']['summary'],
                'skills' => $application['resume']['skills'],
                'education' => $application['resume']['education'],
                'experience' => $application['resume']['experience'],
            ]);

            // Create the job application
            JobApplication::create([
                'jobVacancyId' => $jobVacancy->id,
                'userId' => $applicant->id,
                'resumeId' => $resume->id,
                'status' => $application['status'],
                'aiGeneratedScore' => $application['aiGeneratedScore'],
                'aiGeneratedFeedback' => $application['aiGeneratedFeedback'],
            ]);
        }

    }
}
