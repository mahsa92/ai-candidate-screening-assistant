<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screening Report - AI Candidate Screening Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="mb-8">
            <a href="/" class="text-blue-600 hover:underline">&larr; Back to form</a>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-2">Screening Report</h1>
        <p class="text-gray-600 mb-8">AI-generated candidate screening report based on the provided CV and job description.</p>

        <div class="space-y-6">
            {{-- Candidate Info --}}
            @if(isset($cvData['candidate_name']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Candidate</h2>
                    <p class="text-lg"><strong>{{ $cvData['candidate_name'] }}</strong></p>
                    @if(isset($cvData['years_of_experience']))
                        <p class="text-gray-600 mt-1">{{ $cvData['years_of_experience'] }} years of experience</p>
                    @endif
                    @if(isset($cvData['education']))
                        <p class="text-gray-600">Education: {{ $cvData['education'] }}</p>
                    @endif
                </div>
            @endif

            {{-- Fit Score --}}
            @if(isset($report['fit_score']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Fit Score</h2>
                    <div class="flex items-center gap-4">
                        <div class="text-5xl font-bold {{ $report['fit_score'] >= 70 ? 'text-green-600' : ($report['fit_score'] >= 40 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $report['fit_score'] }}
                        </div>
                        <div class="text-gray-500 text-lg">/ 100</div>
                    </div>
                </div>
            @endif

            {{-- Strengths --}}
            @if(isset($report['strengths']) && count($report['strengths']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Top Strengths</h2>
                    <ol class="list-decimal list-inside space-y-2">
                        @foreach($report['strengths'] as $strength)
                            <li class="text-gray-700">{{ $strength }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            {{-- Gaps --}}
            @if(isset($report['gaps']) && count($report['gaps']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Top Gaps</h2>
                    <ol class="list-decimal list-inside space-y-2">
                        @foreach($report['gaps'] as $gap)
                            <li class="text-gray-700">{{ $gap }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            {{-- Interview Questions --}}
            @if(isset($report['interview_questions']) && count($report['interview_questions']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Suggested Interview Questions</h2>
                    <ol class="list-decimal list-inside space-y-2">
                        @foreach($report['interview_questions'] as $question)
                            <li class="text-gray-700">{{ $question }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>

        {{-- Skill & Experience details --}}
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            @if(isset($cvData['skills']) && count($cvData['skills']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($cvData['skills'] as $skill)
                            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(isset($cvData['previous_job_titles']) && count($cvData['previous_job_titles']))
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Previous Job Titles</h3>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($cvData['previous_job_titles'] as $title)
                            <li class="text-gray-700">{{ $title }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
