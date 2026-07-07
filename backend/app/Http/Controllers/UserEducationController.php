<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserEducation\StoreUserEducationRequest;
use App\Http\Requests\UserEducation\UpdateUserEducationRequest;
use App\Http\Resources\UserEducationsResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\UserEducation;
use Cloudinary\Cloudinary;
use Exception;

class UserEducationController extends Controller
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

    public function storeUserEducation(StoreUserEducationRequest $request, User $user)
    {
        $uploadedPublicIds = [];
        try {
            $data = $request->validated();
            $user_educations_count = $user->user_educations()->count();
            if ($user_educations_count === 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'Max 5 education data',
                    'data' => null,
                ], 409);
            }

            $file = $request->file('docFile')->getRealPath();
            $this->options['asset_folder'] = 'hr_management_system/user-docs';
            $this->options['public_id'] = $user->id.'-education-certificate-'.($user_educations_count + 1);
            $result = $this->uploadApi->upload($file, $this->options);
            if (isset($result['public_id'])) {
                $uploadedPublicIds[] = $result['public_id'];
                $data['education_certificate_public_id'] = $result['public_id'];
            }

            $user->user_educations()->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Success store user education',
                'data' => new UserResource($user->load('user_educations')),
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

    public function updateUserEducation(UpdateUserEducationRequest $request, UserEducation $userEducation)
    {
        $uploadedPublicIds = [];
        try {
            $data = $request->validated();
            $file = $request->file('docFile');
            if ($file) {
                $filePath = $file->getRealPath();
                $this->options['asset_folder'] = 'hr_management_system/user-docs';
                $this->options['public_id'] = $userEducation->education_certificate_public_id;

                $result = $this->uploadApi->upload($filePath, $this->options);
                if (isset($result['public_id'])) {
                    $uploadedPublicIds[] = $result['public_id'];
                    $data['education_certificate_public_id'] = $result['public_id'];
                }
            }

            $userEducation->update($data);
            $userEducation->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update user education',
                'data' => new UserEducationsResource($userEducation),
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

    public function getUserEducations(User $user)
    {
        try {
            $userEducations = $user->user_educations;

            return response()->json([
                'success' => true,
                'message' => 'Success get user education',
                'data' => UserEducationsResource::collection($userEducations),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteUserEducation(UserEducation $userEducation)
    {
        try {
            $userEducation->delete();
            if ($userEducation->education_certificate_public_id) {
                $this->uploadApi->destroy($userEducation->education_certificate_public_id, [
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
