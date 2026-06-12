<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Candidate Screening Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">AI Candidate Screening Assistant</h1>
        <p class="text-gray-600 mb-8">Paste a job description and a candidate's CV to get an AI-powered screening report.</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/screen" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="job_description" class="block text-sm font-semibold text-gray-700 mb-1">Job Description</label>
                <textarea name="job_description" id="job_description" rows="8"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Paste the full job description here...">{{ old('job_description') }}</textarea>
            </div>

            <div>
                <label for="cv_text" class="block text-sm font-semibold text-gray-700 mb-1">Candidate CV</label>
                <textarea name="cv_text" id="cv_text" rows="8"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Paste the candidate's CV (plain text) here...">{{ old('cv_text') }}</textarea>
            </div>

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                Generate Screening Report
            </button>
        </form>
    </div>
</body>
</html>
