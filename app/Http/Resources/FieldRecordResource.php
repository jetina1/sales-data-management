<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FieldRecordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'phone_number' => $this->phone_number,
            'gender' => $this->gender->value,
            'address' => $this->address,
            'category' => $this->category,
            'notes' => $this->notes,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'collector_id' => $this->collector_id,
            'region_id' => $this->region_id,
            'zone_id' => $this->zone_id,
            'district_id' => $this->district_id,
            'kebele_id' => $this->kebele_id,
            'verification_comment' => $this->verification_comment,
            'verified_at' => $this->verified_at?->toIso8601String(),
            'reviewer_id' => $this->reviewer_id,
            'review_claimed_at' => $this->review_claimed_at?->toIso8601String(),
            'reviewer' => $this->whenLoaded('reviewer', fn () => $this->reviewer ? [
                'id' => $this->reviewer->id,
                'name' => $this->reviewer->name,
            ] : null),
            'collector' => new UserResource($this->whenLoaded('collector')),
            'region' => $this->whenLoaded('region', fn () => ['id' => $this->region->id, 'name' => $this->region->name]),
            'zone' => $this->whenLoaded('zone', fn () => ['id' => $this->zone->id, 'name' => $this->zone->name]),
            'district' => $this->whenLoaded('district', fn () => ['id' => $this->district->id, 'name' => $this->district->name]),
            'kebele' => $this->whenLoaded('kebele', fn () => $this->kebele ? ['id' => $this->kebele->id, 'name' => $this->kebele->name] : null),
            'attachments' => $this->whenLoaded('attachments'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
