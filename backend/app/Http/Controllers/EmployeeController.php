<?php

namespace App\Http\Controllers;

use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeDetailResource;
use App\Http\Resources\EmployeeResource;
use App\Http\Resources\UserResource;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Cloudinary\Cloudinary;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    protected $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key' => env('CLOUDINARY_KEY'),
                'api_secret' => env('CLOUDINARY_SECRET'),
            ],
            'url' => [
                'secure' => true,
            ],
        ]);
    }

    public function storeEmployee(StoreEmployeeRequest $request)
    {
        try {
            $data = $request->validated();

            $user = DB::transaction(function () use ($data) {
                $userData = $data['user'];
                $employmentData = $data['employment'];

                // create user
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password']),
                ]);

                // create employee
                $user->employee()->create($employmentData);

                // Add company access and role
                $user->companies()->syncWithoutDetaching($employmentData['company_id'], ['is_default' => true]);

                $role = Role::where('name', 'USER')->first();

                $user->user_company_accesses()->where('company_id', $employmentData['company_id'])
                    ->first()
                    ->roles()
                    ->syncWithoutDetaching($role->id);

                return $user;
            });

            return response()->json([
                'success' => true,
                'message' => 'Employee stored successfully',
                'data' => new UserResource($user->load([
                    'employee' => [
                        'company',
                        'branch',
                        'department',
                        'position',
                    ],
                ])),
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function updateEmployee(UpdateEmployeeRequest $request, Employee $employee)
    {
        try {
            $user = $employee->user;
            $data = $request->validated();

            $user = DB::transaction(function () use ($data, $user) {
                $userData = $data['user'];
                $employmentData = $data['employment'];
                // update user
                $user->update($userData);

                // update employee
                unset($employmentData['main_department_id'], $employmentData['sub_department_id']);
                $user->employee()->update($employmentData);

                // // Update company access and role
                // $previousDefaultCompanyId = $user->companies()
                // ->wherePivot('is_default', true)
                // ->pluck('companies.id');
                // if($previousDefaultCompanyId->isNotEmpty()) {
                //     $user->companies()->detact($previousDefaultCompanyId);
                // }

                // $user->companies()->syncWithoutDetaching($employmentData['company_id'], ['is_default' => true]);

                // $role = Role::where('name', 'USER')->first();

                // $user->user_company_accesses()->where('company_id', $employmentData['company_id'])
                //     ->first()
                //     ->roles()
                //     ->syncWithoutDetaching($role->id);

                return $user;
            });

            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully',
                'data' => new UserResource($user->load([
                    'employee' => [
                        'company',
                        'branch',
                        'department',
                        'position',
                    ],
                ])),
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getTrace(),
            ], 500);
        }
    }
    // public function storeEmployee(StoreEmployeeRequest $request)
    // {
    //     $uploadedPublicIds = [];
    //     try {
    //         $data = $request->validated();

    //         $user = DB::transaction(function () use ($data, $request, &$uploadedPublicIds) {
    //             $userData = $data['user'];
    //             $employmentData = $data['employment'];
    //             $personalData = $data['personal'];
    //             $educationsData = $data['educations'];
    //             $worksData = $data['works'];

    //             $uploadApi = $this->cloudinary->uploadApi();
    //             $options = [
    //                 'asset_folder' => '',
    //                 'public_id' => '',
    //                 'overwrite' => true,
    //                 'resource_type' => 'image',
    //                 'type' => 'authenticated',
    //             ];

    //             // create user
    //             $user = User::create([
    //                 'name' => $userData['name'],
    //                 'email' => $userData['email'],
    //                 'password' => Hash::make($userData['password']),
    //             ]);

    //             // create employee
    //             $user->employee()->create($employmentData);

    //             // create personal information
    //             $file = $request->file('personal.imageFile')->getRealPath();
    //             $options['asset_folder'] = 'hr_management_system/user-avatars';
    //             $options['public_id'] = $user->id.'-avatar';
    //             $result = $uploadApi->upload($file, $options);
    //             if (isset($result['public_id'])) {
    //                 $uploadedPublicIds[] = $result['public_id'];
    //             }
    //             $personalData['profile_picture_public_id'] = $options['public_id'];

    //             $user->user_personal_information()->create($personalData);

    //             // create education data
    //             foreach ($educationsData as $index => $edu) {
    //                 $file = $request->file("educations.{$index}.docFile")->getRealPath();
    //                 $options['asset_folder'] = 'hr_management_system/user-docs';
    //                 $options['public_id'] = $user->id.'-education-certificate-'.$index;
    //                 $result = $uploadApi->upload($file, $options);
    //                 if (isset($result['public_id'])) {
    //                     $uploadedPublicIds[] = $result['public_id'];
    //                 }
    //                 $edu['education_certificate_public_id'] = $options['public_id'];

    //                 $user->user_educations()->create($edu);
    //             }

    //             // create work experience
    //             foreach ($worksData as $index => $work) {
    //                 $file = $request->file("works.{$index}.docFile")->getRealPath();
    //                 $options['asset_folder'] = 'hr_management_system/user-docs';
    //                 $options['public_id'] = $user->id.'-letter-of-employment'.$index;
    //                 $result = $uploadApi->upload($file, $options);
    //                 if (isset($result['public_id'])) {
    //                     $uploadedPublicIds[] = $result['public_id'];
    //                 }
    //                 $work['letter_of_employment_public_id'] = $options['public_id'];

    //                 $user->user_work_experiences()->create($work);
    //             }

    //             // Add company access and role
    //             $user->companies()->syncWithoutDetaching($employmentData['company_id'], ['is_default' => true]);

    //             $role = Role::where('name', 'USER')->first();

    //             $user->user_company_accesses()->where('company_id', $employmentData['company_id'])
    //                 ->first()
    //                 ->roles()
    //                 ->syncWithoutDetaching($role->id);

    //             return $user;
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Employee stored successfully',
    //             'data' => new UserResource($user->load([
    //                 'employee' => [
    //                     'company',
    //                     'branch',
    //                     'department',
    //                     'position',
    //                 ],
    //                 'user_personal_information',
    //                 'user_educations',
    //                 'user_work_experiences',
    //             ])),
    //         ], 201);

    //     } catch (Exception $e) {
    //         $uploadApi = $this->cloudinary->uploadApi();
    //         foreach ($uploadedPublicIds as $publicId) {
    //             $uploadApi->destroy($publicId);
    //         }

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occured',
    //             'error' => $e->getTrace(),
    //         ], 500);
    //     }
    // }

    public function getUserEmployee(User $user)
    {
        try {
            $employee = $user->employee;

            return response()->json([
                'success' => true,
                'message' => 'Success get employee data',
                'data' => new EmployeeResource($employee),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getEmployeeDetails(User $user)
    {

        try {
            $user->load([
                'employee',
                'user_personal_information',
                'user_educations',
                'user_work_experiences',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => new EmployeeDetailResource($user),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getEmployeeById(Employee $employee)
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Success get employee data',
                'data' => new EmployeeResource($employee),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getEmployeeUser(Employee $employee)
    {
        try {
            $employee->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Successfully get employee user data',
                'data' => new EmployeeResource($employee),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getEmployeeCompany(Employee $employee)
    {
        try {
            $employee->load('company');

            return response()->json([
                'success' => true,
                'message' => "Successfully get employee's company",
                'data' => new EmployeeResource($employee),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getEmployeeBranch(Employee $employee)
    {
        try {
            $employee->load('branch');

            return response()->json([
                'success' => true,
                'message' => "Successfully get employee's branch",
                'data' => new EmployeeResource($employee),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getEmployeeDepartment(Employee $employee)
    {
        try {
            $employee->load('department');

            return response()->json([
                'success' => true,
                'message' => "Successfully get employee's department",
                'data' => new EmployeeResource($employee),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // public function updateEmployee(UpdateEmployeeRequest $request, Employee $employee)
    // {
    //     try {
    //         $data = $request->validated();
    //         $employee->update($data);
    //         $employee->refresh();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Success update employee data',
    //             'data' => new EmployeeResource($employee),
    //         ], 200);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occured',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function deleteEmployee(Employee $employee)
    {
        try {
            $employee->delete();

            return response()->json([
                'success' => true,
                'message' => 'Employee deleted successfully',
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
