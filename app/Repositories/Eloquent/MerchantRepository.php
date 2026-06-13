<?php

namespace App\Repositories\Eloquent;

use App\Models\Merchant;
use Illuminate\Pagination\LengthAwarePaginator;

class MerchantRepository extends BaseRepository
{
    public function __construct(Merchant $model)
    {
        parent::__construct($model);
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery()
            ->with([
                'salesRep', 'businessSector',
                'address.region', 'bankAccount.branch',
            ]);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('registered_trade_name', 'like', "%{$search}%")
                    ->orWhere('tin_number', 'like', "%{$search}%")
                    ->orWhere('msisdn', 'like', "%{$search}%")
                    ->orWhere('application_id', 'like', "%{$search}%")
                    ->orWhereHas('bankAccount', fn ($b) => $b->where('account_number', 'like', "%{$search}%"));
            });
        }

        if (! empty($filters['editable_only'])) {
            $query->whereIn('status', ['draft', 'rejected']);
        }

        foreach (['status', 'business_type', 'sales_rep_id', 'business_sector_id'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (! empty($filters['region_id'])) {
            $query->whereHas('address', fn ($q) => $q->where('region_id', $filters['region_id']));
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->paginate($perPage);
    }
}
