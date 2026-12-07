<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'CompanyID' => $this->CompanyID,
            'CompanyName' => $this->CompanyName,
            'CompanyAddress' => $this->CompanyAddress,
            'CompanyCity' => $this->CompanyCity,
            'CompanyCountry' => $this->CompanyCountry,
            'CompanyInitial' => $this->CompanyInitial,
            'Remark' => $this->Remark,
            'dtRecord' => $this->dtRecord,
            'dtModified' => $this->dtModified,
            'user_add_name' => $this->whenLoaded('userAdd', fn () => $this->userAdd?->name),
            'user_edit_name' => $this->whenLoaded('userEdit', fn () => $this->userEdit?->name),
        ];
    }
}
