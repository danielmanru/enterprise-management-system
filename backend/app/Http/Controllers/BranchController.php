<?php

namespace App\Http\Controllers;

use App\Http\Requests\Branch\StoreBranchRequest;
use App\Http\Requests\Branch\UpdateBranchRequest;
use App\Http\Resources\BranchResource;
use App\Http\Resources\DepartmentResource;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Position;
use Exception;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function storeBranch(StoreBranchRequest $request, Company $company)
    {
        try {
            $data = $request->validated();
            $data['is_active'] = true;
            $branch = $company->branches()->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Branch stored successfully',
                'data' => new BranchResource($branch),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBranchByCompanyId(string $companyId)
    {
        try {
            $branches = Branch::select(['id', 'name'])
                ->where('company_id', $companyId)
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Success get branch data',
                'data' => $branches,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBranchById(Branch $branch)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Successfully get branch data',
                'data' => new BranchResource($branch),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBranchPositions(Request $request, Branch $branch)
    {
        try {
            $search = trim($request->get('search'));
            $searchField = trim($request->get('searchField'));
            $sort = trim($request->get('sort'));
            $paginate = trim($request->get('paginate'));
            $department_id = trim($request->get('departmentId'));
            $sub_department_id = trim($request->get('subDepartmentId'));
            if ($paginate === 'false') {
                $positions = Position::whereHas('department', function ($q) use ($branch) {
                    $q->where('branch_id', $branch->id);
                })->with('department')->get();
                $result = Position::collection($positions);
            } else {
                if ($search && $searchField) {
                    if ($sort === 'desc') {
                        $positionsQuery = Position::whereHas('department', function ($q) use ($branch) {
                            $q->where('branch_id', $branch->id);
                        })->with('department')
                            ->when($department_id && ! $sub_department_id, function ($q) use ($department_id) {
                                $q->where('department_id', $department_id);
                            })
                            ->when($sub_department_id, function ($q) use ($sub_department_id) {
                                $q->where('department_id', $sub_department_id);
                            })
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $branch->positions_paginated = $positionsQuery;
                    } else {
                        $positionsQuery = Position::whereHas('department', function ($q) use ($branch) {
                            $q->where('branch_id', $branch->id);
                        })->with('department')
                            ->when($department_id && ! $sub_department_id, function ($q) use ($department_id) {
                                $q->where('department_id', $department_id);
                            })
                            ->when($sub_department_id, function ($q) use ($sub_department_id) {
                                $q->where('department_id', $sub_department_id);
                            })
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->paginate(10);
                        $branch->positions_paginated = $positionsQuery;
                    }
                } else {
                    if ($sort == 'desc') {
                        $positionsQuery = Position::whereHas('department', function ($q) use ($branch) {
                            $q->where('branch_id', $branch->id);
                        })->with('department')
                            ->when($department_id && ! $sub_department_id, function ($q) use ($department_id) {
                                $q->where('department_id', $department_id);
                            })
                            ->when($sub_department_id, function ($q) use ($sub_department_id) {
                                $q->where('department_id', $sub_department_id);
                            })
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $branch->positions_paginated = $positionsQuery;
                    } else {
                        $positionsQuery = Position::whereHas('department', function ($q) use ($branch) {
                            $q->where('branch_id', $branch->id);
                        })->with('department')
                            ->when($department_id && ! $sub_department_id, function ($q) use ($department_id) {
                                $q->where('department_id', $department_id);
                            })
                            ->when($sub_department_id, function ($q) use ($sub_department_id) {
                                $q->where('department_id', $sub_department_id);
                            })
                            ->paginate(10);
                        $branch->positions_paginated = $positionsQuery;
                    }
                }
                $result = new BranchResource($branch);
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

    public function countBranchPositions(Branch $branch)
    {
        try {
            $departments = $branch->departments()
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

    public function countBranchEmployees(Branch $branch)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => $branch->employees()->count(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBranchDepartments(Request $request, Branch $branch)
    {
        try {
            $search = trim($request->get('search'));
            $searchField = trim($request->get('searchField'));
            $sort = trim($request->get('sort'));
            $paginate = trim($request->get('paginate'));
            if ($paginate === 'false') {
                $departments = Department::select(['id', 'name', 'main_department_id'])
                    ->where('branch_id', $branch->id)
                    ->with('mainDepartment')
                    ->withCount(['positions', 'employees'])
                    ->get();
                $result = DepartmentResource::collection($departments);
            } else {
                if ($search && $searchField) {
                    if ($sort === 'desc') {
                        $departmentsQuery = Department::where('branch_id', $branch->id)
                            ->with('mainDepartment')
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $branch->departments_paginated = $departmentsQuery;
                    } else {
                        $departmentsQuery = Department::where('branch_id', $branch->id)
                            ->with('mainDepartment')
                            ->where($searchField, 'ILIKE', "%$search%")
                            ->paginate(10);
                        $branch->departments_paginated = $departmentsQuery;
                    }
                } else {
                    if ($sort == 'desc') {
                        $departmentsQuery = Department::where('branch_id', $branch->id)
                            ->with('mainDepartment')
                            ->orderBy('name', 'desc')
                            ->paginate(10);
                        $branch->departments_paginated = $departmentsQuery;
                    } else {
                        $departmentsQuery = Department::where('branch_id', $branch->id)
                            ->with('mainDepartment')
                            ->paginate(10);
                        $branch->departments_paginated = $departmentsQuery;
                    }

                }
                $result = new BranchResource($branch);
            }

            return response()->json([
                'success' => true,
                'message' => 'Success get departments data',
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

    public function getBranchCompany(Branch $branch)
    {
        try {
            $branch->load('company');

            return response()->json([
                'success' => true,
                'message' => "Successfully branch's company",
                'data' => new BranchResource($branch),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBranchEmployees(Branch $branch)
    {
        try {
            $branch->load([
                'departments.positions.employees.user',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Success get branch's employees",
                'data' => new BranchResource($branch),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateBranch(UpdateBranchRequest $request, Branch $branch)
    {
        try {
            $data = $request->validated();
            $branch->update($data);
            $branch->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update branch data',
                'data' => new BranchResource($branch),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteBranch(Branch $branch)
    {
        try {
            $branch->delete();

            return response()->json([
                'success' => true,
                'message' => 'Branch deleted successfully',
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
