<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPersonalInformation extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'date_of_birth',
        'id_card_number',
        'marital_status',
        'address',
        'phone_number',
        'emergency_contact',
        'profile_picture_public_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
