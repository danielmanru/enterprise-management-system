<?php

namespace App\Models;

use App\Policies\DepartmentPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[UsePolicy(DepartmentPolicy::class)]
class Department extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected static function booted()
    {
        // static::creating(function ($department) {
        //     if ($department->company && $department->company->trashed()) {
        //         throw new \Exception('Company sudah dihapus, tidak bisa menambah department.');
        //     }
        // });
    }

    protected $fillable = [
        'company_id',
        'branch_id',
        'main_department_id',
        'name',
        'code',
        'is_active',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function subDepartments()
    {
        return $this->hasMany(self::class, 'main_department_id');
    }

    public function mainDepartment()
    {
        return $this->belongsTo(self::class, 'main_department_id');
    }
}
