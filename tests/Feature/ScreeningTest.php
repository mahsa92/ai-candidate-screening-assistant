<?php

namespace Tests\Feature;

use App\Services\GeminiService;
use Tests\TestCase;

class ScreeningTest extends TestCase
{
    public function test_screen_returns_report_with_mocked_gemini_service(): void
    {
        $mock = $this->mock(GeminiService::class, function ($mock) {
            // Step 1: extractCvData returns structured CV data
            $mock->shouldReceive('extractCvData')
                ->once()
                ->withArgs(fn ($cvText) => str_contains($cvText, 'Jane Doe'))
                ->andReturn([
                    'candidate_name' => 'Jane Doe',
                    'skills' => ['PHP', 'Laravel', 'Vue.js'],
                    'years_of_experience' => 5,
                    'education' => 'BSc Computer Science',
                    'previous_job_titles' => ['Backend Developer', 'Full Stack Engineer'],
                ]);

            // Step 2: generateScreeningReport returns the screening report
            $mock->shouldReceive('generateScreeningReport')
                ->once()
                ->andReturn([
                    'fit_score' => 85,
                    'strengths' => [
                        'Strong backend development experience with PHP and Laravel',
                        'Solid understanding of modern frontend frameworks like Vue.js',
                        '5 years of relevant industry experience',
                    ],
                    'gaps' => [
                        'No experience with cloud infrastructure (AWS/GCP)',
                        'Lacks team leadership experience',
                        'No domain expertise in our specific industry',
                    ],
                    'interview_questions' => [
                        'How would you design a scalable REST API?',
                        'Describe a complex Laravel project you have worked on.',
                        'How do you approach testing in your applications?',
                        'Tell us about a time you had to debug a production issue.',
                        'Where do you see your career in the next 3 years?',
                    ],
                ]);
        });

        $response = $this->post('/screen', [
            'job_description' => 'We are looking for a senior PHP developer with Laravel experience...',
            'cv_text' => "Jane Doe\n5 years experience\nSkills: PHP, Laravel, Vue.js\nBSc Computer Science",
        ]);

        $response->assertStatus(200);
        $response->assertSee('Jane Doe');
        $response->assertSee('85');
        $response->assertSee('Strong backend development experience');
        $response->assertSee('No experience with cloud infrastructure');
        $response->assertSee('How would you design a scalable REST API?');
    }

    public function test_screen_requires_both_fields(): void
    {
        $response = $this->post('/screen', []);

        $response->assertSessionHasErrors(['job_description', 'cv_text']);
    }

    public function test_form_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Job Description');
        $response->assertSee('Candidate CV');
        $response->assertSee('Generate Screening Report');
    }
}
