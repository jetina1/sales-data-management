<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DataEntryQueueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference_code' => $this->reference_code,
            'title' => $this->title,
            'description' => $this->description,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'file_url' => $this->downloadUrl(),
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'merchant_id' => $this->merchant_id,
            'merchant' => $this->whenLoaded('merchant', fn () => $this->merchant ? [
                'id' => $this->merchant->id,
                'application_id' => $this->merchant->application_id,
                'registered_trade_name' => $this->merchant->registered_trade_name,
            ] : null),
            'collector_id' => $this->collector_id,
            'assigned_to' => $this->assigned_to,
            'collector' => $this->whenLoaded('collector', fn () => $this->collector ? [
                'id' => $this->collector->id,
                'name' => $this->collector->name,
            ] : null),
            'assignee' => $this->whenLoaded('assignee', fn () => $this->assignee ? [
                'id' => $this->assignee->id,
                'name' => $this->assignee->name,
            ] : null),
            'creator' => $this->whenLoaded('creator', fn () => $this->creator ? [
                'id' => $this->creator->id,
                'name' => $this->creator->name,
                'role' => $this->creator->role->value,
            ] : null),
            'sales_registration' => $this->whenLoaded('salesRegistration', fn () => $this->salesRegistration ? [
                'id' => $this->salesRegistration->id,
                'reference_code' => $this->salesRegistration->reference_code,
                'type' => $this->salesRegistration->type->value,
                'type_label' => $this->salesRegistration->type->label(),
                'registration_scope' => $this->salesRegistration->registration_scope?->label(),
                'registration_date' => $this->salesRegistration->registration_date?->format('Y-m-d'),
                'sales_name' => $this->salesRegistration->sales_name,
                'sales_phone_number' => $this->salesRegistration->sales_phone_number,
                'organization_name' => $this->salesRegistration->organization_name,
                'phone_number' => $this->salesRegistration->phone_number,
                'parent_short_code' => $this->salesRegistration->parent_short_code,
                'tin_number' => $this->salesRegistration->tin_number,
                'trade_licence_number' => $this->salesRegistration->trade_licence_number,
                'owner_name' => $this->salesRegistration->owner_name,
                'city' => $this->salesRegistration->city,
                'district' => $this->salesRegistration->district,
                'agent_name' => $this->salesRegistration->agent_name,
                'agent_code' => $this->salesRegistration->agent_code,
                'region' => $this->salesRegistration->region,
                'kebele' => $this->salesRegistration->kebele,
                'business_type' => $this->salesRegistration->business_type?->label(),
                'cbe_short_code' => $this->salesRegistration->cbe_short_code,
                'sales_rep' => $this->salesRegistration->relationLoaded('salesRep') && $this->salesRegistration->salesRep ? [
                    'id' => $this->salesRegistration->salesRep->id,
                    'name' => $this->salesRegistration->salesRep->name,
                ] : null,
            ] : null),
            'invalid_reason' => $this->invalid_reason,
            'invalidated_at' => $this->invalidated_at?->toIso8601String(),
            'invalidated_by' => $this->whenLoaded('invalidatedBy', fn () => $this->invalidatedBy ? [
                'id' => $this->invalidatedBy->id,
                'name' => $this->invalidatedBy->name,
            ] : null),
            'sales_notified_at' => $this->sales_notified_at?->toIso8601String(),
            'external_reference' => $this->external_reference,
            'registration_short_code' => $this->registrationShortCode(),
            'notes' => $this->notes,
            'started_at' => $this->started_at?->toIso8601String(),
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
