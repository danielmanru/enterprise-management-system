<?php

namespace App\Http\Controllers;

use App\Http\Requests\Department\StoreDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\PositionsListResource;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Position;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function storeCompanyDepartment(Request $req, StoreDepartmentRequest $request, Company $company)
    {
        try {
            $mainDepartmentId = trim($req->get('mainDepartmentId'));
            $data = $request->validated();
            $request->validate([
                'name' => [
                    'required',
                    Rule::unique('departments')->where(function ($query) use ($company) {
                        return $query
                            ->where('branch_id', null)
                            ->where('company_id', $company->id);
                    }),
                ],
            ]);
            $data['is_active'] = true;

            if ($mainDepartmentId) {
                $mainDepartment = Department::find($mainDepartmentId);
                $data['company_id'] = $company->id;
                $department = $mainDepartment->subDepartments()->create($data);
            } else {
                $department = $company->departments()->create($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Company department stored successfully',
                'data' => new DepartmentResource($department),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function storeBranchDepartment(Request $req, StoreDepartmentRequest $request, Branch $branch)
    {
        try {
            $mainDepartmentId = trim($req->get('mainDepartmentId'));
            $data = $request->validated();
            $data['is_active'] = true;
            $data['company_id'] = $branch->company->id;
            $request->validate([
                'name' => [
                    'required',
                    Rule::unique('departments')->where(function ($query) use ($branch) {
                        return $query
                            ->where('branch_id', $branch->id)
                            ->where('company_id', $branch->company->id);
                    }),
                ],
            ]);

            if ($mainDepartmentId) {
                $mainDepartment = Department::find($mainDepartmentId);
                $data['branch_id'] = $branch->id;
                $department = $mainDepartment->subDepartments()->create($data);
            } else {
                $department = $branch->departments()->create($data);
            }

            // $department->load('branch');

            return response()->json([
                'success' => true,
                'message' => 'Branch department stored successfully',
                'data' => new DepartmentResource($department),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getDepartmentById(Department $department)
    {
        try {
            $department->load('company');
            if ($department->branch_id) {
                $department->load('branch');
            }
            if ($department->main_department_id) {
                $department->load('mainDepartment');
            }

            return response()->json([
                'success' => true,
                'message' => 'Successfully get department data',
                'data' => new DepartmentResource($department),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function countDepartmentsEmployees(Department $department)
    {
        try {
            $positions = $department->positions()
                ->withCount('employees')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => PositionsListResource::collection($positions),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getDepartmentBranch(Department $department)
    {
        try {
            $department->load('branch');

            return response()->json([
                'success' => true,
                'message' => "Successfully get department's branch",
                'data' => new DepartmentResource($department),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getDepartmentCompany(Department $department)
    {
        try {
            $department->load('company');

            return response()->json([
                'success' => true,
                'message' => "Successfully get department's company",
                'data' => new DepartmentResource($department),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getDepartmentEmployees(Department $department)
    {
        try {
            $department->load([
                'positions.employees.user',
            ]);

            return response()->json([
                'succes' => true,
                'message' => "Success get department's employees",
                'data' => new DepartmentResource($department),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getDepartmentPositions(Department $department)
    {
        try {
            $positions = Position::whereHas('department', function ($q) use ($department) {
                $q->where('id', $department->id)->orWhere('main_department_id', $department->id);
            })->get();

            return response()->json([
                'success' => true,
                'message' => "Success get department's positions",
                'data' => PositionsListResource::collection($positions),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateDepartment(UpdateDepartmentRequest $request, Department $department)
    {
        try {
            $data = $request->validated();
            $department->update($data);
            $department->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update department data',
                'data' => new DepartmentResource($department),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteDepartment(Department $department)
    {
        try {
            $department->delete();

            return response()->json([
                'success' => true,
                'message' => 'Department deleted successfully',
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
