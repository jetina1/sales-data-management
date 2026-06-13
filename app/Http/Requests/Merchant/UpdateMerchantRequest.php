<?php

namespace App\Http\Requests\Merchant;

class UpdateMerchantRequest extends StoreMerchantRequest
{
    public function authorize(): bool
    {
        $merchant = $this->route('merchant');

        return $merchant && $this->user()->can('update', $merchant);
    }
}
