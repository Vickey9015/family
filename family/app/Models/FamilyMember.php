<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'name',
        'birthdate',
        'is_married',
        'wedding_date',
        'education',
        'photo_path',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'wedding_date' => 'date',
        'is_married' => 'boolean',
    ];

    // Define the inverse relationship with Family
    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}