<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role->value,
            'role_label' => $this->role->label(),
            'can_update_profile' => $request->user()?->can('update', $this->resource),
            'employee_status' => $this->employee_status->value,
            'region_id' => $this->region_id,
            'zone_id' => $this->zone_id,
            'district_id' => $this->district_id,
            'region' => $this->whenLoaded('region', fn () => ['id' => $this->region->id, 'name' => $this->region->name]),
            'zone' => $this->whenLoaded('zone', fn () => ['id' => $this->zone->id, 'name' => $this->zone->name]),
            'district' => $this->whenLoaded('district', fn () => ['id' => $this->district->id, 'name' => $this->district->name]),
            'parent_short_codes' => $this->whenLoaded('salesRegistrations', function () {
                return $this->salesRegistrations
                    ->pluck('parent_short_code')
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();
            }),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
