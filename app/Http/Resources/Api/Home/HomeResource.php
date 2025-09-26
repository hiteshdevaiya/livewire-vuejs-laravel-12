<?php

namespace App\Http\Resources\Api\Home;

use App\Http\Resources\Api\Bank\BankResource;
use Illuminate\Http\Resources\Json\JsonResource;

class HomeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request): array
    {
        return [
            'type' => $this->type,
            'value' => $this->type === 'image'
                ? [
                    'dark' => $this->dark_image,
                    'light' => $this->light_image,
                ]
                : $this->value,
        ];
    }
}
