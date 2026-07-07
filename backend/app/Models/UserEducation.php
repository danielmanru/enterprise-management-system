<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserEducation extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'school',
        'degree',
        'field_of_study',
        'start_month',
        'start_year',
        'end_month',
        'end_year',
        'grade',
        'education_certificate_public_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
