<?php

namespace App\Models;

use App\Policies\UserCompanyRolePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[UsePolicy(UserCompanyRolePolicy::class)]
class UserCompanyRole extends Pivot
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'user_company_roles';

    protected $fillable = [
        'user_company_access_id',
        'role_id',
    ];

    public function user_company_access()
    {
        return $this->belongsTo(UserCompanyAccess::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
