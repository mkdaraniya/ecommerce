<?php

namespace App\Services\Product;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttributeService
{
    public function create(array $data): Attribute
    {
        return DB::transaction(function () use ($data) {
            $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

            $attribute = Attribute::create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'type' => $data['type'],
                'is_global' => $data['is_global'] ?? true,
                'is_filterable' => $data['is_filterable'] ?? false,
                'is_required' => $data['is_required'] ?? false,
                'display_order' => $data['display_order'] ?? 0,
            ]);

            if (!empty($data['values'])) {
                $this->syncValues($attribute, $data['values']);
            }

            return $attribute->load('values');
        });
    }

    public function update(Attribute $attribute, array $data): Attribute
    {
        return DB::transaction(function () use ($attribute, $data) {
            $attribute->update($data);

            if (isset($data['values'])) {
                $this->syncValues($attribute, $data['values']);
            }

            return $attribute->fresh()->load('values');
        });
    }

    public function delete(Attribute $attribute): void
    {
        DB::transaction(function () use ($attribute) {
            foreach ($attribute->values as $value) {
                if ($value->image) {
                    Storage::disk('public')->delete($value->image);
                }
            }
            $attribute->values()->delete();
            $attribute->delete();
        });
    }

    public function syncValues(Attribute $attribute, array $values): void
    {
        $existingIds = [];
        foreach ($values as $item) {
            if (isset($item['id'])) {
                $value = AttributeValue::find($item['id']);
                if ($value) {
                    if (isset($item['image']) && $item['image'] instanceof \Illuminate\Http\UploadedFile) {
                        if ($value->image) {
                            Storage::disk('public')->delete($value->image);
                        }
                        $item['image'] = $item['image']->store('attributes', 'public');
                    }
                    $value->update($item);
                    $existingIds[] = $value->id;
                }
            } else {
                $item['attribute_id'] = $attribute->id;
                $item['slug'] = $item['slug'] ?? Str::slug($item['value']);
                if (isset($item['image']) && $item['image'] instanceof \Illuminate\Http\UploadedFile) {
                    $item['image'] = $item['image']->store('attributes', 'public');
                }
                $value = AttributeValue::create($item);
                $existingIds[] = $value->id;
            }
        }

        $attribute->values()->whereNotIn('id', $existingIds)->delete();
    }

    public function getAllFilterable(): \Illuminate\Database\Eloquent\Collection
    {
        return Attribute::where('is_filterable', true)
            ->with('values')
            ->orderBy('display_order')
            ->get();
    }

    public function generateVariants(Attribute $attribute, array $options): array
    {
        $combinations = [[]];
        foreach ($options as $values) {
            $newCombinations = [];
            foreach ($combinations as $combination) {
                foreach ($values as $value) {
                    $newCombinations[] = array_merge($combination, [$value]);
                }
            }
            $combinations = $newCombinations;
        }
        return $combinations;
    }

    public function assignToProduct(\App\Models\Product $product, array $attributes): void
    {
        $product->attributes()->delete();
        foreach ($attributes as $attr) {
            $product->attributes()->create([
                'attribute_id' => $attr['attribute_id'],
                'attribute_value_id' => $attr['value_id'] ?? null,
                'value' => $attr['value'] ?? null,
            ]);
        }
    }
}
