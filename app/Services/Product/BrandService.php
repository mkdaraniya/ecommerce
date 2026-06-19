<?php

namespace App\Services\Product;

use App\Models\Brand;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandService
{
    public function create(array $data): Brand
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        if (isset($data['logo'])) {
            $data['logo'] = $data['logo']->store('brands', 'public');
        }

        return Brand::create($data);
    }

    public function update(Brand $brand, array $data): Brand
    {
        if (isset($data['logo'])) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $data['logo'] = $data['logo']->store('brands', 'public');
        }

        $brand->update($data);
        return $brand;
    }

    public function delete(Brand $brand): void
    {
        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }
        $brand->products()->detach();
        $brand->delete();
    }

    public function getAllActive(): \Illuminate\Database\Eloquent\Collection
    {
        return Brand::where('status', 'active')
            ->withCount('products')
            ->orderBy('name')
            ->get();
    }

    public function toggleFeatured(Brand $brand): Brand
    {
        $brand->update(['is_featured' => !$brand->is_featured]);
        return $brand;
    }
}
