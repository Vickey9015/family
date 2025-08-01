<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    use HasFactory;

    protected $fillable = [
        'head_name',
        'head_surname',
        'head_birthdate',
        'head_mobile',
        'head_address',
        'head_state',
        'head_city',
        'head_pincode',
        'head_is_married',
        'head_wedding_date',
        'head_hobbies',
        'head_photo_path',
    ];

    protected $casts = [
        'head_birthdate' => 'date',
        'head_wedding_date' => 'date',
        'head_hobbies' => 'array', // Cast hobbies to array for easy handling
        'head_is_married' => 'boolean',
    ];

    // Define the relationship with FamilyMember
    public function members()
    {
        return $this->hasMany(FamilyMember::class);
    }
}