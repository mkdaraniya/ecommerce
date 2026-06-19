<?php

namespace App\Services\Address;

use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function create(User $user, array $data): Address
    {
        return DB::transaction(function () use ($user, $data) {
            if (!empty($data['is_default'])) {
                $user->addresses()->update(['is_default' => false]);
            }

            if ($user->addresses()->count() === 0) {
                $data['is_default'] = true;
            }

            return $user->addresses()->create($data);
        });
    }

    public function update(Address $address, array $data): Address
    {
        DB::transaction(function () use ($address, $data) {
            if (!empty($data['is_default'])) {
                $address->user->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update($data);
        });

        return $address->fresh();
    }

    public function delete(Address $address): void
    {
        DB::transaction(function () use ($address) {
            $wasDefault = $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $firstAddress = $address->user->addresses()->first();
                if ($firstAddress) {
                    $firstAddress->update(['is_default' => true]);
                }
            }
        });
    }

    public function setDefault(Address $address): Address
    {
        DB::transaction(function () use ($address) {
            $address->user->addresses()
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);

            $address->update(['is_default' => true]);
        });

        return $address;
    }

    public function getAddresses(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return $user->addresses()->orderBy('is_default', 'desc')->latest()->get();
    }

    public function getBillingAddresses(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return $user->addresses()
            ->whereIn('type', ['billing', 'both'])
            ->orderBy('is_default', 'desc')
            ->get();
    }

    public function getShippingAddresses(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return $user->addresses()
            ->whereIn('type', ['shipping', 'both'])
            ->orderBy('is_default', 'desc')
            ->get();
    }

    public function getDefaultAddress(User $user): ?Address
    {
        return $user->addresses()->where('is_default', true)->first();
    }

    public function getDefaultShippingAddress(User $user): ?Address
    {
        return $user->addresses()
            ->whereIn('type', ['shipping', 'both'])
            ->where('is_default', true)
            ->first();
    }

    public function getDefaultBillingAddress(User $user): ?Address
    {
        return $user->addresses()
            ->whereIn('type', ['billing', 'both'])
            ->where('is_default', true)
            ->first();
    }

    public function findById(int $addressId, User $user): ?Address
    {
        return $user->addresses()->find($addressId);
    }
}
