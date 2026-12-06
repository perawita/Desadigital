<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\ModuleReview;
use App\Models\Control\ModuleSubmission;
use App\Models\Control\SystemActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeveloperReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $submissions = ModuleSubmission::with([
            'development.module',
            'development.developer',
            'version',
            'submitter',
            'reviews.reviewer',
        ])
        ->latest('submitted_at')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $submissions,
        ]);
    }

    public function submitReview(Request $request, int $id): JsonResponse
    {
        $submission = ModuleSubmission::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:approved,changes_requested,rejected',
            'feedback' => 'required|string|max:2000',
        ]);

        $review = ModuleReview::create([
            'module_submission_id' => $submission->id,
            'reviewer_id' => auth()->id() ?? 1,
            'review_status' => $validated['review_status'],
            'feedback' => $validated['feedback'],
            'reviewed_at' => now(),
        ]);

        $submission->update(['status' => $validated['review_status']]);

        // Jika diapprove, otomatis publish versi modulnya
        if ($validated['review_status'] === 'approved' && $submission->version) {
            $submission->version->update(['status' => 'stable']);
            $submission->development?->module?->update(['status' => 'published']);
        }

        SystemActivity::log(
            'REVIEW_MODULE_SUBMISSION',
            "Hasil review modul {$submission->development?->module?->name}: {$validated['review_status']}",
            subjectType: ModuleSubmission::class,
            subjectId: $submission->id,
            payload: $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Review pengajuan modul berhasil disimpan.',
            'data' => $review->load('reviewer'),
        ]);
    }
}
