<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserWorkExperience extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'position',
        'company',
        'start_month',
        'start_year',
        'end_month',
        'end_year',
        'letter_of_employment_public_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
