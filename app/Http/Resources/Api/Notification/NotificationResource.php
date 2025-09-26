<?php

namespace App\Http\Resources\Api\Notification;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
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
            'title' => __($this->data['title'], $this->data['variables'] ?? []),
            'message' => __($this->data['message'], $this->data['variables'] ?? []),
            'type' => $this->data['type'] ?? null,
            'variables' => !empty($this->data['variables']) ? $this->data['variables'] : null,
            'read_at' => $this->read_at,
            // 'created_at' => Carbon::toClient($this->created_at)->diffForHumans(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
