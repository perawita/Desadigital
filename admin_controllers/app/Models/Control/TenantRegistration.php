<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantRegistration extends ControlModel
{
    protected $table = 'tenant_registrations';

    protected $fillable = [
        'village_name',
        'requested_subdomain',
        'village_code',
        'district',
        'regency',
        'province',
        'address',
        'kades_name',
        'applicant_name',
        'applicant_position',
        'applicant_email',
        'applicant_phone',
        'sk_kades_number',
        'sk_kades_file',
        'plan_id',
        'budget_amount',
        'duration_months',
        'status', // pending, approved, rejected
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'tenant_id',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'budget_amount' => 'integer',
        'duration_months' => 'integer',
    ];

    /**
     * Alias atribut agar kompatibel dengan penamaan form frontend.
     */
    public function getSubdomainAttribute(): ?string
    {
        return $this->requested_subdomain;
    }

    public function getOperatorNameAttribute(): ?string
    {
        return $this->applicant_name;
    }

    public function getOfficialEmailAttribute(): ?string
    {
        return $this->applicant_email;
    }

    public function getWhatsappNumberAttribute(): ?string
    {
        return $this->applicant_phone;
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
