<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserCompanyAccess\StoreUserCompanyAccessRequest;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\UserResource;
use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Exception;

class UserCompanyAccessController extends Controller
{
    public function storeUserCompanyAccess(StoreUserCompanyAccessRequest $request, User $user)
    {
        try {
            $data = $request->validated();
            $employee = Employee::where('user_id', $user->id)->firstOrFail();
            $is_default = false;

            if ($employee->company_id === $data['company_id']) {
                $is_default = true;
            }
            $data['is_default'] = $is_default;

            $user->companies()->attach($data['company_id'], ['is_default' => $is_default]);
            $user->refresh();

            return response()->json([
                'success' => true,
                'message' => 'User company access stored successfully',
                'data' => new UserResource($user->load(['companies'])),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUserCompanyAccess(User $user)
    {
        try {
            $user->load([
                'user_company_accesses.company',
                'user_company_accesses.roles',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully get company access data',
                'data' => new UserResource($user),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUsersWithAccessToCompany(Company $company)
    {
        try {
            $company->load('users');

            return response()->json([
                'success' => true,
                'message' => "Success get users that can access company with id : $company->id",
                'data' => new CompanyResource($company),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteUserCompanyAccess(User $user, Company $company)
    {
        try {
            if (! $user->companies()->where('companies.id', $company->id)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User doesnt has access to this company',
                ], 404);
            }

            $user->companies()->detach($company->id);

            return response()->json([
                'success' => true,
                'message' => 'User company access deleted successfully',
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
