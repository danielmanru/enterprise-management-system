<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\HasCompanyRolesAndPermissions;
use App\Policies\UserPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[UsePolicy(UserPolicy::class)]
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasCompanyRolesAndPermissions, HasFactory, HasUuids, Notifiable, SoftDeletes;

    protected static function booted()
    {
        static::deleting(function ($user) {
            $user->employee()->delete();
            $user->user_personal_information()->delete();
            $user->user_educations()->delete();
            $user->user_work_experiences()->delete();
            $user->user_company_accesses()->delete();
        });

        // static::restoring(function ($user) {
        //     $user->posts()->onlyTrashed()->restore();
        // });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function user_personal_information()
    {
        return $this->hasOne(UserPersonalInformation::class);
    }

    public function user_educations()
    {
        return $this->hasMany(UserEducation::class);
    }

    public function user_work_experiences()
    {
        return $this->hasMany(UserWorkExperience::class);
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'user_company_accesses', 'user_id', 'company_id')
            ->using(UserCompanyAccess::class)
            ->withPivot('is_default')
            ->withTimestamps();
    }

    public function user_company_accesses()
    {
        return $this->hasMany(UserCompanyAccess::class);
    }
}
