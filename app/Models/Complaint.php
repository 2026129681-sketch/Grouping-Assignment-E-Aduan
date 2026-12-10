<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Complaint extends Model
{
    public const STATUSES = ['Pending', 'In Progress', 'Resolved', 'Rejected'];
    public const PRIORITIES = ['Biasa', 'Segera', 'Kritikal'];

    protected $fillable = [
        'reference_no', 'user_id', 'location_id', 'category_id', 'unit_id', 'room',
        'priority', 'title', 'description', 'phone', 'attachment', 'status',
    ];

    // URLs use the reference number (ADU-2026-101) instead of the numeric id
    public function getRouteKeyName(): string
    {
        return 'reference_no';
    }

    /* ---------------- Relationships ---------------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->latest();
    }

    public function latestResponse(): HasOne
    {
        return $this->hasOne(ComplaintResponse::class)->latestOfMany();
    }

    /* ---------------- Accessors used by the views ---------------- */

    public function getReporterNameAttribute(): string
    {
        return $this->user->name;
    }

    public function getReporterMatricAttribute(): string
    {
        return $this->user->matric_no;
    }

    public function getReporterRoleAttribute(): string
    {
        return $this->user->role === 'staff' ? 'Staff' : 'Student';
    }

    public function getScopeAttribute(): string
    {
        return $this->location->scope;
    }

    public function getLocationNameAttribute(): string
    {
        return $this->location->name;
    }

    public function getCategoryNameAttribute(): string
    {
        return $this->category->name;
    }

    public function getTechnicianLabelAttribute(): string
    {
        return $this->unit?->technician_label ?? 'Belum Ditugaskan';
    }

    public function getAttachmentNameAttribute(): string
    {
        return $this->attachment ? basename($this->attachment) : 'Tiada lampiran';
    }

    public function getSubmittedAtLabelAttribute(): string
    {
        return $this->created_at->format('d M Y, h:i A');
    }

    public function getAdminNoteAttribute(): string
    {
        return $this->latestResponse?->remarks
            ?? 'Aduan diterima dan menunggu semakan pegawai fasiliti.';
    }

    /* ---------------- Query scopes ---------------- */

    // Search by reference, title, room, complainant, location or technician
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! filled($term)) {
            return $query;
        }

        $like = '%' . trim($term) . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('reference_no', 'like', $like)
                ->orWhere('title', 'like', $like)
                ->orWhere('room', 'like', $like)
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('matric_no', 'like', $like))
                ->orWhereHas('location', fn ($l) => $l->where('name', 'like', $like))
                ->orWhereHas('unit', fn ($u) => $u->where('technician_label', 'like', $like));
        });
    }

    public function scopeWithStatus(Builder $query, ?string $status): Builder
    {
        return filled($status) && $status !== 'All' ? $query->where('status', $status) : $query;
    }

    public function scopeWithPriority(Builder $query, ?string $priority): Builder
    {
        return filled($priority) && $priority !== 'All' ? $query->where('priority', $priority) : $query;
    }

    // Fakulti or Kolej Kediaman
    public function scopeInScope(Builder $query, ?string $scope): Builder
    {
        return filled($scope) && $scope !== 'All'
            ? $query->whereHas('location', fn ($l) => $l->where('scope', $scope))
            : $query;
    }

    // Complaints handled by a technical unit (assigned to it, or its categories)
    public function scopeForUnit(Builder $query, Unit $unit): Builder
    {
        return $query->where(function (Builder $q) use ($unit) {
            $q->where('unit_id', $unit->id)
                ->orWhereHas('category', fn ($c) => $c->where('unit_id', $unit->id));
        });
    }

    // What the logged-in person is allowed to see
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (! $user->isAdmin()) {
            return $query->where('user_id', $user->id);
        }

        return $user->isUnitWorker() ? $query->forUnit($user->unit) : $query;
    }
}
