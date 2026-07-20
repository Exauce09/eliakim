<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Services\CvStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvController extends Controller
{
    public function __construct(private CvStorageService $cvStorageService) {}

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Cv::class);

        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        try {
            $this->cvStorageService->store($request->file('cv'), $validated['candidate_id']);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['cv' => $e->getMessage()]);
        }

        return back()->with('success', 'CV téléversé avec succès.');
    }

    public function download(Cv $cv): StreamedResponse
    {
        $this->authorize('download', $cv);

        return Storage::disk('local')->download($cv->stored_path, $cv->original_filename);
    }
}
