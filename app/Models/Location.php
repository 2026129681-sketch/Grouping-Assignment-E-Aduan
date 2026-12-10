<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    public const SCOPES = ['Fakulti', 'Kolej Kediaman'];

    protected $fillable = ['name', 'scope'];

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
