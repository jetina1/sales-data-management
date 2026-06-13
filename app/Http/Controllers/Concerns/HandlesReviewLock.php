<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\MerchantStatus;
use App\Enums\RecordStatus;
use App\Exceptions\ReviewStateException;
use App\Models\FieldRecord;
use App\Models\Merchant;
use App\Services\ReviewLockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait HandlesReviewLock
{
    protected function claimFieldRecordReview(Request $request, FieldRecord $record): FieldRecord
    {
        $this->authorize('verify', $record);

        if (! in_array($record->status, [RecordStatus::Pending, RecordStatus::UnderReview], true)) {
            throw new ReviewStateException('This record is not available for review.');
        }

        app(ReviewLockService::class)->claim($record, $request->user());

        return $record->fresh()->load(['collector', 'region', 'district', 'reviewer']);
    }

    protected function releaseFieldRecordReview(Request $request, FieldRecord $record): JsonResponse
    {
        app(ReviewLockService::class)->release($record, $request->user());

        return response()->json(['message' => 'Review lock released']);
    }

    protected function claimMerchantReview(Request $request, Merchant $merchant): Merchant
    {
        $this->authorize('verify', $merchant);

        if (! in_array($merchant->status, [MerchantStatus::Submitted, MerchantStatus::UnderReview, MerchantStatus::Approved], true)) {
            throw new ReviewStateException('This application is not available for review.');
        }

        app(ReviewLockService::class)->claim($merchant, $request->user());

        return $merchant->fresh()->load([
            'address.region', 'address.district', 'bankAccount.branch', 'operator',
            'documents', 'businessSector', 'salesRep', 'reviewer',
        ]);
    }

    protected function releaseMerchantReview(Request $request, Merchant $merchant): JsonResponse
    {
        app(ReviewLockService::class)->release($merchant, $request->user());

        return response()->json(['message' => 'Review lock released']);
    }
}
