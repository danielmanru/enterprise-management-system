<?php

namespace App\Http\Controllers;

use Cloudinary\Cloudinary;
use Exception;
use Illuminate\Http\Request;

class FileUploadController extends Controller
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

    public function store(Request $request)
    {
        try {
            $type = $request->input('uploadType');
            $fileName = $request->input('fileName');

            $uploadApi = $this->cloudinary->uploadApi();

            $options = [
                'asset_folder' => '',
                'public_id' => $fileName,
                'overwrite' => true,
                'resource_type' => 'image',
                'type' => 'authenticated',
            ];

            if ($type === 'image') {
                $request->validate([
                    'image' => ['required', 'image', 'max:2048'],
                ]);
                $file = $request->file('image')->getRealPath();

                $options['asset_folder'] = 'hr_management_system/user-avatars';

                $result = $uploadApi->upload($file, $options);
                $signedUrl = $this->cloudinary->image($result['public_id'])
                    ->deliveryType('authenticated')
                    ->signUrl(true)
                    ->addFlag('attachment')
                    ->toUrl();

            } elseif ($type === 'document') {
                $request->validate([
                    'document' => ['required', 'file', 'mimes:pdf', 'max:5120'],
                ]);

                $file = $request->file('document')->getRealPath();

                $options['asset_folder'] = 'hr_management_system/user-docs';

                $result = $uploadApi->upload($file, $options);

                $signedUrl = $this->cloudinary->image($result['public_id'])
                    ->deliveryType('authenticated')
                    ->signUrl(true)
                    ->addFlag('attachment')
                    ->toUrl();
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid upload type',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'Success upload file',
                'data' => [
                    'public_id' => $result['public_id'],
                    'url' => $signedUrl,
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getTrace(),
            ], 500);
        }
    }

    public function destroy(string $publicId)
    {
        try {
            $uploadApi = $this->cloudinary->uploadApi();
            $result = $uploadApi->destroy($publicId, [
                'resource_type' => 'image',
                'type' => 'authenticated',
                'invalidate' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Success delete file',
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
}
