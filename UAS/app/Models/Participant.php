<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'full_name',
        'identifier_number',
        'email',
        'phone',
        'institution',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
