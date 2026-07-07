<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserPersonalInformation\StoreUserPersonalInformationRequest;
use App\Http\Requests\UserPersonalInformation\UpdateUserPersonalInformationRequest;
use App\Http\Resources\UserPersonalInformationResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\UserPersonalInformation;
use Cloudinary\Cloudinary;
use Exception;

class UserPersonalInformationController extends Controller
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

    public function storeUserPersonalInformation(StoreUserPersonalInformationRequest $request, User $user)
    {
        try {
            if ($user->user_personal_information) {
                return response()->json([
                    'success' => false,
                    'message' => 'User already has personal information',
                    'data' => null,
                ], 409);
            }

            $data = $request->validated();
            $user->user_personal_information()->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Success store user personal information',
                'data' => new UserResource($user->load('user_personal_information')),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateUserPersonalInformation(UpdateUserPersonalInformationRequest $request, User $user)
    {
        $uploadedPublicIds = [];
        $uploadApi = $this->cloudinary->uploadApi();
        try {
            $data = $request->validated();
            $userId = $user->id;
            $options = [
                'asset_folder' => 'hr_management_system/user-avatars',
                'public_id' => $userId.'-avatar',
                'invalidate'=> true,
                'overwrite' => true,
                'resource_type' => 'image',
                'type' => 'authenticated',
            ];

            if ($request->file('imageFile')) {
                $file = $request->file('imageFile')->getRealPath();
                $result = $uploadApi->upload($file, $options);
                if (isset($result['public_id'])) {
                    $uploadedPublicIds[] = $result['public_id'];
                }
                $data['profile_picture_public_id'] = $result['public_id'];
            }

            $user->user_personal_information()->updateOrCreate([],$data);
            $user->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success store user personal information',
                'data' => new UserPersonalInformationResource($user->user_personal_information),
            ], 200);
        } catch (Exception $e) {
            foreach ($uploadedPublicIds as $publicId) {
                $uploadApi->destroy($publicId, [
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

    public function getUserPersonalInformation(User $user)
    {
        try {
            $userPersonalInformation = $user->user_personal_information;

            return response()->json([
                'success' => true,
                'message' => 'Success get user personal information',
                'data' => new UserPersonalInformationResource($userPersonalInformation),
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
