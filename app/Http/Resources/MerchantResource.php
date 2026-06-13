<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MerchantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'application_id' => $this->application_id,
            'registered_trade_name' => $this->registered_trade_name,
            'business_type' => $this->business_type?->value,
            'business_type_label' => $this->business_type?->label(),
            'business_sector_id' => $this->business_sector_id,
            'business_sector' => $this->whenLoaded('businessSector', fn () => [
                'id' => $this->businessSector->id,
                'name' => $this->businessSector->name,
            ]),
            'trade_license_number' => $this->trade_license_number,
            'trade_license_expiry' => $this->trade_license_expiry?->format('Y-m-d'),
            'tin_number' => $this->tin_number,
            'msisdn' => $this->msisdn,
            'alternative_phone' => $this->alternative_phone,
            'email' => $this->email,
            'lawful_business_declared' => (bool) $this->lawful_business_declared,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'merchant_id' => $this->merchant_id,
            'registration_reference' => $this->registration_reference,
            'ready_for_cbe_submission' => $this->ready_for_cbe_submission,
            'cbe_submission_at' => $this->cbe_submission_at?->toIso8601String(),
            'verification_checklist' => $this->verification_checklist,
            'reviewer_id' => $this->reviewer_id,
            'review_claimed_at' => $this->review_claimed_at?->toIso8601String(),
            'reviewer' => $this->whenLoaded('reviewer', fn () => $this->reviewer ? [
                'id' => $this->reviewer->id,
                'name' => $this->reviewer->name,
            ] : null),
            'is_editable' => $this->isEditable(),
            'requires_company_documents' => $this->requiresCompanyDocuments(),
            'sales_rep' => new UserResource($this->whenLoaded('salesRep')),
            'address' => $this->whenLoaded('address', fn () => [
                'region_id' => $this->address->region_id,
                'zone_id' => $this->address->zone_id,
                'district_id' => $this->address->district_id,
                'kebele_id' => $this->address->kebele_id,
                'house_number' => $this->address->house_number,
                'landmark' => $this->address->landmark,
                'region' => $this->address->region?->name,
                'zone' => $this->address->zone?->name,
                'district' => $this->address->district?->name,
                'kebele' => $this->address->kebele?->name,
            ]),
            'bank_account' => $this->whenLoaded('bankAccount', fn () => [
                'account_name' => $this->bankAccount->account_name,
                'account_number' => $this->bankAccount->account_number,
                'branch_id' => $this->bankAccount->branch_id,
                'branch' => $this->bankAccount->branch?->name,
            ]),
            'operator' => $this->whenLoaded('operator', fn () => [
                'full_name' => $this->operator->full_name,
                'position' => $this->operator->position,
                'national_id_type' => $this->operator->national_id_type?->value,
                'national_id_type_label' => $this->operator->national_id_type?->label(),
                'id_number' => $this->operator->id_number,
                'date_of_birth' => $this->operator->date_of_birth?->format('Y-m-d'),
                'mobile_number' => $this->operator->mobile_number,
            ]),
            'documents' => $this->whenLoaded('documents', fn () => $this->documents->map(fn ($doc) => [
                'id' => $doc->id,
                'document_type' => $doc->document_type->value,
                'document_type_label' => $doc->document_type->label(),
                'file_name' => $doc->file_name,
                'mime_type' => $doc->mime_type,
                'file_size' => $doc->file_size,
                'url' => $doc->url(),
            ])),
            'status_history' => $this->whenLoaded('statusHistory', fn () => $this->statusHistory->map(fn ($s) => [
                'status' => $s->status->value,
                'status_label' => $s->status->label(),
                'comment' => $s->comment,
                'action_taken' => $s->action_taken,
                'user' => $s->user?->name,
                'created_at' => $s->created_at->toIso8601String(),
            ])),
            'comments' => $this->whenLoaded('comments', fn () => $this->comments->map(fn ($c) => [
                'comment' => $c->comment,
                'user' => $c->user?->name,
                'created_at' => $c->created_at->toIso8601String(),
            ])),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
