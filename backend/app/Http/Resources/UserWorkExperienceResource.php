<?php

namespace App\Http\Resources;

use Cloudinary\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserWorkExperienceResource extends JsonResource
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
            'position' => $this->position,
            'company' => $this->company,
            'start_month' => $this->start_month,
            'start_year' => $this->start_year,
            'end_month' => $this->end_month,
            'end_year' => $this->end_year,
            'docUrl' => $this->letter_of_employment_public_id
                ? $this->cloudinary
                    ->image($this->letter_of_employment_public_id)
                    ->version(time())
                    ->deliveryType('authenticated')
                    ->addFlag('attachment')
                    ->signUrl(true)
                    ->toUrl()
                : null,
        ];
    }
}
