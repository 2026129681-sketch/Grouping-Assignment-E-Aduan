<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = ['slug', 'name', 'technician_name', 'technician_label', 'technician_phone', 'duty_status'];

    // Icon and badge colours used by the UI for each unit
    private const UI = [
        'elektrik' => ['fa-bolt', 'bg-amber-500/15 text-amber-600 dark:text-amber-400'],
        'hvac'     => ['fa-snowflake', 'bg-sky-500/15 text-sky-600 dark:text-sky-400'],
        'ict'      => ['fa-wifi', 'bg-purple-500/15 text-purple-600 dark:text-purple-300'],
        'sivil'    => ['fa-faucet-drip', 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400'],
    ];

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getIconAttribute(): string
    {
        return self::UI[$this->slug][0] ?? 'fa-screwdriver-wrench';
    }

    public function getBadgeClassAttribute(): string
    {
        return self::UI[$this->slug][1] ?? 'bg-slate-500/15 text-slate-600';
    }
}
