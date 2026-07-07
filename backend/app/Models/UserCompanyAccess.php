<?php

namespace App\Models;

use App\Policies\UserCompanyAccessPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[UsePolicy(UserCompanyAccessPolicy::class)]
class UserCompanyAccess extends Pivot
{
    protected static function booted()
    {
        static::deleting(function ($user) {
            $user->user_company_roles()->delete();
        });

        // static::restoring(function ($user) {
        //     $user->posts()->onlyTrashed()->restore();
        // });
    }

    use HasFactory, HasUuids;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'user_company_accesses';

    protected $fillable = [
        'user_id',
        'company_id',
        'is_default',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_company_roles', 'user_company_access_id', 'role_id')
            ->using(UserCompanyRole::class)
            ->withTimestamps();
    }

    public function user_company_roles()
    {
        return $this->hasMany(UserCompanyRole::class);
    }
}
