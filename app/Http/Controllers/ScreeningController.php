<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScreeningRequest;
use App\Services\GeminiService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ScreeningController extends Controller
{
    public function __construct(
        private readonly GeminiService $geminiService
    ) {}

    public function index(): View
    {
        return view('form');
    }

    public function screen(ScreeningRequest $request): View|RedirectResponse
    {
        $validated = $request->validated();
        $jobDescription = $validated['job_description'];
        $cvText = $validated['cv_text'];

        try {
            $cvData = $this->geminiService->extractCvData($cvText);
            $report = $this->geminiService->generateScreeningReport($cvData, $jobDescription);

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['api_error' => $e->getMessage()]);
        }

        return view('result', [
            'cvData' => $cvData,
            'report' => $report,
            'jobDescription' => $jobDescription,
        ]);
    }
}
