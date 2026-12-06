<?php

namespace App\Models;

use App\Models\Control\Tenant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $connection = 'control';

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $appends = ['id_user'];

    protected $fillable = [
        'id_user',
        'nama_depan',
        'nama_belakang',
        'name',
        'email',
        'nomer',
        'role', // 'admin', 'tenant' (dan subperan: superadmin, village_admin, operator, staff)
        'status', // 'active', 'inactive', 'suspended'
        'online',
        'last_active_at',
        'avatar',
        'tenant_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_active_at' => 'datetime',
            'online' => 'boolean',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function ($user) {
            if (empty($user->id_user) && !empty($user->id)) {
                $user->id_user = $user->id;
            }
        });

        static::created(function ($user) {
            if (empty($user->id_user)) {
                $user->id_user = $user->id;
                $user->saveQuietly();
            }
        });
    }

    public function getIdUserAttribute(): ?int
    {
        return $this->attributes['id_user'] ?? $this->attributes['id'] ?? null;
    }

    public function setIdUserAttribute($value): void
    {
        if ($value !== null) {
            $this->attributes['id_user'] = (int) $value;
        }
    }

    public function getNameAttribute(): string
    {
        if (!empty($this->attributes['name'])) {
            return $this->attributes['name'];
        }
        $full = trim(($this->attributes['nama_depan'] ?? '') . ' ' . ($this->attributes['nama_belakang'] ?? ''));
        return $full ?: 'Pengguna';
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        if (empty($this->attributes['nama_depan']) && !empty($value)) {
            $parts = explode(' ', trim($value), 2);
            $this->attributes['nama_depan'] = $parts[0];
            $this->attributes['nama_belakang'] = $parts[1] ?? '';
        }
    }

    public function setNamaDepanAttribute($value): void
    {
        $this->attributes['nama_depan'] = $value;
        if (empty($this->attributes['name'])) {
            $this->attributes['name'] = trim(($value ?? '') . ' ' . ($this->attributes['nama_belakang'] ?? ''));
        }
    }

    public function setNamaBelakangAttribute($value): void
    {
        $this->attributes['nama_belakang'] = $value;
        if (empty($this->attributes['name'])) {
            $this->attributes['name'] = trim(($this->attributes['nama_depan'] ?? '') . ' ' . ($value ?? ''));
        }
    }

    public function getNomerAttribute(): ?string
    {
        return $this->attributes['nomer'] ?? null;
    }

    public function setNomerAttribute($value): void
    {
        $this->attributes['nomer'] = $value;
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->attributes['nomer'] ?? null;
    }

    public function setPhoneAttribute($value): void
    {
        $this->attributes['nomer'] = $value;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }

    public function isTenant(): bool
    {
        return in_array($this->role, ['tenant', 'village_admin', 'operator', 'staff']);
    }

    /**
     * Desa / Tenant relasi kepemilikan user.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /**
     * Tenant-tenant yang dimiliki oleh member pengguna ini.
     */
    public function memberTenants(): HasMany
    {
        return $this->hasMany(Tenant::class, 'id_user');
    }

    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeVillageAdmins(Builder $query): Builder
    {
        return $query->whereIn('role', ['tenant', 'village_admin']);
    }
}
