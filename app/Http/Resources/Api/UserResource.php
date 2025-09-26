<?php

namespace App\Http\Resources\Api;

use App\Http\Resources\Api\Bank\BankResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'profile_picture' => $this->name ? $this->profile_picture : null,
            'locale' => $this->locale,
            'bank' => new BankResource($this->bank),
            'access_token' => $this->when(isset($this->access_token), $this->access_token),
        ];
    }
}
