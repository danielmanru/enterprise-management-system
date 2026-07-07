<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\EmployeeResource;
use App\Http\Resources\UserResource;
use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function getUser(Request $request)
    {
        try {
            $user = $request->user();
            $user->load('user_personal_information');
            return response()->json([
                'success' => true,
                'message' => 'Successfully get user data',
                'data' => new UserResource($user),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUserById(User $user)
    {
        try {
            $userData = User::where('id', $user->id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Successfully get user data',
                'data' => new UserResource($userData),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUserEmployeeData(User $user)
    {
        try {
            $employee = Employee::with(['department.mainDepartment'])->where('user_id', $user->id)->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Success get user employee data',
                'data' => new EmployeeResource($employee),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function setCompany(Company $company)
    {
        try {
            $user = Auth::user();
            if (! ($user->companies()->where('company_id', $company->id)->exists())) {
                return response()->json([
                    'success' => false,
                    'message' => "You don't have permission to access this company",
                    'data' => null,
                ]);
            }
            session(['company_id' => $company->id]);

            return response()->json([
                'success' => true,
                'message' => 'Success set company session',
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

    public function updatesUser(UpdateUserRequest $request, User $user)
    {
        try {
            $data = $request->validated();
            $user->update($data);
            $user->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update user data',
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

    public function deleteUser(User $user)
    {
        try {
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Success delete user',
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
