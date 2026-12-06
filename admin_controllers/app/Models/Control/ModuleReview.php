<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModuleReview extends ControlModel
{
    protected $table = 'module_reviews';

    protected $fillable = [
        'module_submission_id',
        'reviewer_id',
        'review_status', // approved, changes_requested, rejected
        'feedback',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(ModuleSubmission::class, 'module_submission_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
