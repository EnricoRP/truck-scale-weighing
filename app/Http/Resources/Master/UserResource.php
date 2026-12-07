<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'user_level' => (int) $this->user_level,
            'role_label' => $this->role_label,
            'created_at' => $this->created_at?->format('d M Y H:i'),
        ];
    }
}
