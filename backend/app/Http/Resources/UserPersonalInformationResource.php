<?php

namespace App\Http\Resources;

use Cloudinary\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPersonalInformationResource extends JsonResource
{
    protected $cloudinary;

    public function __construct($resource)
    {
        parent::__construct($resource);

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

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
            'date_of_birth' => $this->date_of_birth,
            'id_card_number' => $this->id_card_number,
            'marital_status' => $this->marital_status,
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'emergency_contact' => $this->emergency_contact,
            'profile_picture_public_id' => $this->profile_picture_public_id,
            'imageUrl' => $this->profile_picture_public_id
                ? $this->cloudinary
                    ->image($this->profile_picture_public_id)
                    ->version(time())
                    ->deliveryType('authenticated')
                    ->signUrl(true)
                    ->toUrl()
                : null,

        ];
    }
}
