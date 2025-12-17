<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {   if($request->route()->named('getApar')){
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'price_per_night' => $this->price_per_night,
            'available' => $this->available,
        ];
    }
        return parent::toArray($request);
    }
}
