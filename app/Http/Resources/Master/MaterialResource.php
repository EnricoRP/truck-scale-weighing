<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'MaterialID' => $this->MaterialID,
            'MaterialName' => $this->MaterialName,
            'Type' => $this->Type,
            'Category' => $this->Category,
            'Remark' => $this->Remark,
            'dtRecord' => $this->dtRecord,
            'dtModified' => $this->dtModified,
            'user_add_name' => $this->whenLoaded('userAdd', fn () => $this->userAdd?->name),
            'user_edit_name' => $this->whenLoaded('userEdit', fn () => $this->userEdit?->name),
        ];
    }
}
