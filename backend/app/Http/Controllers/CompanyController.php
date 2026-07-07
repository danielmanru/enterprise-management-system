<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\StoreCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\BranchResource;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\EmployeeTableResource;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function storeCompany(StoreCompanyRequest $request)
    {
        try {
            $data = $request->validated();
            $company = Company::create([
                'name' => $data['name'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'is_active' => true,
            ]);

            $users = User::whereHas('user_company_accesses', function ($query) {
                $query->whereHas('roles', function ($query2) {
                    $query2->where('name', 'IT_ADMIN');
                });
            })->get();

            foreach ($users as $user) {
                $user->companies()->syncWithoutDetaching($company->id);

                $it_admin_role_id = Role::where('name', 'IT_ADMIN')->first();

                $user->user_company_accesses()
                    ->where('company_id', $company->id)
                    ->first()
                    ->roles()
                    ->syncWithoutDetaching($it_admin_role_id->id);
            }

            return response()->json([
                'success' => true,
                'message' => 'Company stored successfully',
                'data' => new CompanyResource($company),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCompanyById(Company $company)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Successfully get company data',
                'data' => new CompanyResource($company),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCompanyBranches(Request $request, Company $company)
    {
        try {
            $search = trim($request->get('search'));
            $searchField = trim($request->get('searchField'));
            $sort = trim($request->get('sort'));
            $paginate = trim($request->get('paginate'));
            $status = trim($request->get('status'));
            if ($paginate === 'false') {
                $branches = $company->branches()->select(['id', 'name'])->get();
                $result = BranchResource::collection($branches);
            } else {
                if ($search && $searchField) {
                    if ($sort === 'desc') {
                        $branchesQuery = $company->branches()
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $company->branches_paginated = $branchesQuery;
                    } else {
                        $branchesQuery = $company->branches()
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->paginate(10);
                        $company->branches_paginated = $branchesQuery;
                    }
                } else if ($status && $status !== 'all') {
                    if ($sort === 'desc') {
                        $branchesQuery = $company->branches()
                            ->where('is_active', $status === 'active')
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $company->branches_paginated = $branchesQuery;
                    } else {
                        $branchesQuery = $company->branches()
                            ->where('is_active', $status === 'active')
                            ->paginate(10);
                        $company->branches_paginated = $branchesQuery;
                    }
                } else {
                    if ($sort == 'desc') {
                        $branchesQuery = $company->branches()
                            ->orderBy('name', 'desc')->paginate(10);
                        $company->branches_paginated = $branchesQuery;
                    } else {
                        $branchesQuery = $company->branches()->paginate(10);
                        $company->branches_paginated = $branchesQuery;
                    }

                }
                $result = new CompanyResource($company);
            }

            return response()->json([
                'success' => true,
                'message' => "Success get company's branches",
                'data' => $result,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function countCompanyBranches(Company $company)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => $company->branches()->count(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCompanyDepartments(Request $request, Company $company)
    {
        try {
            $search = trim($request->get('search'));
            $searchField = trim($request->get('searchField'));
            $sort = trim($request->get('sort'));
            $paginate = trim($request->get('paginate'));
            if ($paginate === 'false') {
                $departments = Department::select(['id', 'name', 'main_department_id'])
                    ->where('company_id', $company->id)
                    ->with('mainDepartment')
                    ->whereNull('branch_id')
                    ->get();
                $result = DepartmentResource::collection($departments);
            } else {
                if ($search && $searchField) {
                    if ($sort === 'desc') {
                        $departmentsQuery = Department::where('company_id', $company->id)
                            ->with('mainDepartment')
                            ->whereNull('branch_id')
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $company->departments_paginated = $departmentsQuery;
                    } else {
                        $departmentsQuery = Department::where('company_id', $company->id)
                            ->with('mainDepartment')
                            ->whereNull('branch_id')
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->paginate(10);
                        $company->departments_paginated = $departmentsQuery;
                    }
                } else {
                    if ($sort == 'desc') {
                        $departmentsQuery = Department::where('company_id', $company->id)
                            ->with('mainDepartment')
                            ->whereNull('branch_id')
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $company->departments_paginated = $departmentsQuery;
                    } else {
                        $departmentsQuery = Department::where('company_id', $company->id)
                            ->with('mainDepartment')
                            ->whereNull('branch_id')
                            ->paginate(10);
                        $company->departments_paginated = $departmentsQuery;
                    }

                }
                $result = new CompanyResource($company);
            }

            return response()->json([
                'success' => true,
                'message' => "Success get company's departments",
                'data' => $result,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function countCompanyDepartments(Company $company)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => $company->departments()->count(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // public function getCompanyEmployees(Company $company)
    // {
    //     try {
    //         $company->load([
    //             'branches.departments.mainDepartment',
    //             'branches.departments.positions.employees.user',

    //             // department langsung ke company
    //             'departments.mainDepartment',
    //             'departments.positions.employees.user',
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => "Success get company's employees",
    //             'data' => new CompanyResource($company),
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occured',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function getEmployeesByCompanyId(Request $request, Company $company)
    {
        try {
            $search = trim($request->get('search'));
            $searchField = trim($request->get('searchField'));
            $sort = trim($request->get('sort'));
            $branch_id = trim($request->get('branch_id'));
            $department_id = trim($request->get('department_id'));
            $sub_department_id = trim($request->get('sub_department_id'));
            $position_id = trim($request->get('position_id'));

            if ($sub_department_id && ! $department_id) {
                return response()->json([
                    'message' => 'Sub department requires department',
                ], 422);
            }

            // if ($position_id && ! $sub_department_id) {
            //     return response()->json([
            //         'message' => 'Position requires sub department',
            //     ], 422);
            // }

            $employees = Employee::query()
                ->whereHas('position.department', function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                })
                ->when($branch_id, function ($q) use ($branch_id) {
                    $q->whereHas('position.department.branch', fn ($b) => $b->where('id', $branch_id)
                    );
                })
                ->when($department_id, function ($q) use ($department_id) {
                    $q->whereHas('position.department', function ($d) use ($department_id) {
                        $d->where('main_department_id', $department_id)
                            ->orWhere('id', $department_id);
                    });
                })
                ->when($sub_department_id, function ($q) use ($sub_department_id) {
                    $q->whereHas('position.department', fn ($d) => $d->where('id', $sub_department_id)
                    );
                })

                ->when($position_id, function ($q) use ($position_id) {
                    $q->where('position_id', $position_id);
                })
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->when($search, function ($q) use ($search) {
                    $q->where('users.name', 'ILIKE', "%$search%");
                })
                ->orderBy('users.name', $sort)
                ->select('employees.*')
                ->with([
                    'user',
                    'position.department.mainDepartment',
                    'position.department.branch',
                ])->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Success get employees',
                'data' => EmployeeTableResource::collection($employees->items()),
                'pagination' => [
                    'current_page' => $employees->currentPage(),
                    'per_page' => $employees->perPage(),
                    'total' => $employees->total(),
                    'last_page' => $employees->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function countCompanyEmployees(Company $company)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => $company->employees()->count(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCompanyPositions(Request $request, Company $company)
    {
        try {
            $allowedSearchFields = ['name'];
            $search = trim($request->get('search'));
            $searchField = trim($request->get('searchField'));
            $sort = trim($request->get('sort'));
            $paginate = trim($request->get('paginate'));
            $department_id = trim($request->get('departmentId'));
            $sub_department_id = trim($request->get('subDepartmentId'));
            if ($paginate === 'false') {
                $positions = Position::whereHas('department', function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                })->with('department')->get();
                $result = Position::collection($positions);
            } else {
                $positionsQuery = Position::whereHas('department', function ($q) use ($company) {
        $q->where('company_id', $company->id);
    })
    ->with('department.mainDepartment')
    ->when($department_id && ! $sub_department_id, function ($q) use ($department_id) {
        $q->where('department_id', $department_id);
    })
    ->when($sub_department_id, function ($q) use ($sub_department_id) {
        $q->where('department_id', $sub_department_id);
    })
    ->when(
        filled($search) && in_array($searchField, $allowedSearchFields, true),
        fn ($q) => $q->where($searchField, 'ILIKE', "%{$search}%")
    )
    ->when(
        $sort === 'desc',
        fn ($q) => $q->orderBy('name', 'desc')
    )
    ->paginate(10);

$company->positions_paginated = $positionsQuery;
                $result = new CompanyResource($company);
            }

            return response()->json([
                'success' => true,
                'message' => 'Success get company positions',
                'data' => $result,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function countCompanyPositions(Company $company)
    {
        try {
            $departments = $company->departments()
                ->withCount('positions')
                ->get();

            $totalPositions = $departments->sum('positions_count');

            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => $totalPositions,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateCompany(UpdateCompanyRequest $request, Company $company)
    {
        try {
            $data = $request->validated();
            $company->update($data);
            $company->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update company data',
                'data' => new CompanyResource($company),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteCompany(Company $company)
    {
        try {
            $company->delete();

            return response()->json([
                'success' => true,
                'message' => 'Company deleted successfully',
                'data' => null,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
