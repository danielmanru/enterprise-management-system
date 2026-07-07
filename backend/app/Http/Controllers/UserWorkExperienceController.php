<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserWorkExperience\StoreUserWorkExperiencesRequest;
use App\Http\Requests\UserWorkExperience\UpdateUserWorkExperiencesRequest;
use App\Http\Resources\UserResource;
use App\Http\Resources\UserWorkExperienceResource;
use App\Models\User;
use App\Models\UserWorkExperience;
use Cloudinary\Cloudinary;
use Exception;

class UserWorkExperienceController extends Controller
{
    protected $cloudinary;

    protected $uploadApi;

    protected $options;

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

        $this->uploadApi = $this->cloudinary->uploadApi();

        $this->options = [
            'asset_folder' => '',
            'public_id' => '',
            'overwrite' => true,
            'invalidate' => true,
            'resource_type' => 'image',
            'type' => 'authenticated',
        ];
    }

    public function storeUserWorkExperience(StoreUserWorkExperiencesRequest $request, User $user)
    {
        $uploadedPublicIds = [];
        try {
            $data = $request->validated();
            $user_work_experiences_count = $user->user_work_experiences()->count();
            if ($user_work_experiences_count === 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'Max 5 work experiences data',
                    'data' => null,
                ], 409);
            }

            $file = $request->file('docFile')->getRealPath();
            $this->options['asset_folder'] = 'hr_management_system/user-docs';
            $this->options['public_id'] = $user->id.'-education-certificate-'.($user_work_experiences_count);
            $result = $this->uploadApi->upload($file, $this->options);
            if (isset($result['public_id'])) {
                $uploadedPublicIds[] = $result['public_id'];
                $data['letter_of_employment_public_id'] = $result['public_id'];
            }

            $user->user_work_experiences()->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Success store user work experience',
                'data' => new UserResource($user->load('user_work_experiences')),
            ], 200);
        } catch (Exception $e) {
            foreach ($uploadedPublicIds as $publicId) {
                $this->uploadApi->destroy($publicId, [
                    'resource_type' => 'image',
                    'type' => 'authenticated',
                    'invalidate' => true,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateUserWorkExperience(UpdateUserWorkExperiencesRequest $request, UserWorkExperience $userWorkExperience)
    {
        $uploadedPublicIds = [];
        try {
            $data = $request->validated();
            $file = $request->file('docFile');

            if ($file) {
                $filePath = $file->getRealPath();
                $this->options['asset_folder'] = 'hr_management_system/user-docs';
                $this->options['public_id'] = $userWorkExperience->letter_of_employment_public_id;

                $result = $this->uploadApi->upload($filePath, $this->options);
                if (isset($result['public_id'])) {
                    $uploadedPublicIds[] = $result['public_id'];
                    $data['letter_of_employment_public_id'] = $result['public_id'];
                }
            }

            $userWorkExperience->update($data);
            $userWorkExperience->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update user work experience',
                'data' => new UserWorkExperienceResource($userWorkExperience),
            ], 200);
        } catch (Exception $e) {
            foreach ($uploadedPublicIds as $publicId) {
                $this->uploadApi->destroy($publicId, [
                    'resource_type' => 'image',
                    'type' => 'authenticated',
                    'invalidate' => true,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUserWorkExperiences(User $user)
    {
        try {
            $userWorkExperiences = $user->user_work_experiences;

            return response()->json([
                'success' => true,
                'message' => 'Success get user work experience',
                'data' => UserWorkExperienceResource::collection($userWorkExperiences),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteUserWorkExperience(UserWorkExperience $userWorkExperience)
    {
        try {
            $userWorkExperience->delete();
            if ($userWorkExperience->letter_of_employment_public_id) {
                $this->uploadApi->destroy($userWorkExperience->letter_of_employment_public_id, [
                    'resource_type' => 'image',
                    'type' => 'authenticated',
                    'invalidate' => true,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Success',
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
