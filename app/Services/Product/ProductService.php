<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Tag;
use App\Services\Image\ImageService;
use App\Services\Category\CategoryTreeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ProductService
{
    public function __construct(
        protected ImageService $imageService,
        protected CategoryTreeService $categoryTreeService
    ) {}

    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
            $data['created_by'] = auth()->id();

            if (!isset($data['sku'])) {
                $product = new Product($data);
                $product->save();
                $product->sku = generateSKU($product);
                $product->save();
            } else {
                $product = Product::create($data);
            }

            if (!empty($data['category_ids'])) {
                $product->categories()->sync($data['category_ids']);
            }

            if (!empty($data['tag_ids'])) {
                $product->tags()->sync($data['tag_ids']);
            }

            if (!empty($data['images'])) {
                $this->uploadProductImages($product, $data['images']);
            }

            return $product->load('categories', 'tags', 'images', 'brand', 'vendor');
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $data['updated_by'] = auth()->id();
            $product->update($data);

            if (isset($data['category_ids'])) {
                $product->categories()->sync($data['category_ids']);
            }

            if (isset($data['tag_ids'])) {
                $product->tags()->sync($data['tag_ids']);
            }

            if (!empty($data['images'])) {
                $this->uploadProductImages($product, $data['images']);
            }

            return $product->fresh()->load('categories', 'tags', 'images', 'brand', 'vendor');
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            foreach ($product->images as $image) {
                $this->imageService->delete($image->path);
                $image->delete();
            }
            $product->categories()->detach();
            $product->tags()->detach();
            $product->delete();
        });
    }

    public function duplicate(Product $product): Product
    {
        return DB::transaction(function () use ($product) {
            $copy = $product->replicate();
            $copy->name = $product->name . ' (Copy)';
            $copy->slug = $product->slug . '-copy-' . Str::random(4);
            $copy->sku = null;
            $copy->status = 'draft';
            $copy->save();

            $copy->categories()->sync($product->categories->pluck('id')->toArray());
            $copy->tags()->sync($product->tags->pluck('id')->toArray());

            return $copy;
        });
    }

    public function toggleStatus(Product $product): Product
    {
        $product->update([
            'status' => $product->status === 'published' ? 'draft' : 'published',
        ]);

        return $product;
    }

    public function getRelatedProducts(Product $product, int $limit = 8): LengthAwarePaginator
    {
        $categoryIds = $product->categories->pluck('id')->toArray();

        return Product::where('id', '!=', $product->id)
            ->where('status', 'published')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            })
            ->with('images', 'brand', 'vendor')
            ->take($limit)
            ->paginate($limit);
    }

    public function getUpsellProducts(Product $product, int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        if ($product->upsellProducts->isNotEmpty()) {
            return $product->upsellProducts;
        }

        return Product::where('vendor_id', $product->vendor_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'published')
            ->where('price', '>=', $product->price)
            ->inRandomOrder()
            ->take($limit)
            ->get();
    }

    public function getCrossSellProducts(Product $product, int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        if ($product->crossSellProducts->isNotEmpty()) {
            return $product->crossSellProducts;
        }

        $categoryIds = $product->categories->pluck('id')->toArray();

        return Product::where('id', '!=', $product->id)
            ->where('status', 'published')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            })
            ->where('price', '<=', $product->price)
            ->inRandomOrder()
            ->take($limit)
            ->get();
    }

    public function getFeaturedProducts(int $limit = 12): LengthAwarePaginator
    {
        return Product::where('is_featured', true)
            ->where('status', 'published')
            ->where('visibility', 'visible')
            ->with('images', 'brand', 'vendor', 'categories')
            ->latest()
            ->paginate($limit);
    }

    public function getBestSellers(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Product::where('is_bestseller', true)
            ->where('status', 'published')
            ->where('visibility', 'visible')
            ->with('images', 'brand')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getNewArrivals(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Product::where('is_new', true)
            ->orWhere('created_at', '>=', now()->subDays(30))
            ->where('status', 'published')
            ->where('visibility', 'visible')
            ->with('images', 'brand')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function search(string $keyword, array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? 12;

        $query = Product::where('status', 'published')
            ->where('visibility', 'visible')
            ->with('images', 'brand', 'vendor', 'categories');

        $query->where(function (Builder $q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('short_description', 'like', "%{$keyword}%")
              ->orWhere('sku', 'like', "%{$keyword}%")
              ->orWhereHas('brand', function ($q) use ($keyword) {
                  $q->where('name', 'like', "%{$keyword}%");
              });
        });

        if (!empty($filters['category'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('categories.slug', $filters['category']);
            });
        }

        if (!empty($filters['brand'])) {
            $query->whereHas('brand', function ($q) use ($filters) {
                $q->where('slug', $filters['brand']);
            });
        }

        if (!empty($filters['vendor'])) {
            $query->whereHas('vendor', function ($q) use ($filters) {
                $q->where('slug', $filters['vendor']);
            });
        }

        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        if (!empty($filters['attributes'])) {
            foreach ($filters['attributes'] as $attributeSlug => $value) {
                $query->whereHas('attributes', function ($q) use ($attributeSlug, $value) {
                    $q->whereHas('attribute', function ($q) use ($attributeSlug) {
                        $q->where('slug', $attributeSlug);
                    })->where('value', $value);
                });
            }
        }

        $sortOptions = [
            'newest' => ['created_at', 'desc'],
            'oldest' => ['created_at', 'asc'],
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            'name_asc' => ['name', 'asc'],
            'name_desc' => ['name', 'desc'],
            'popular' => ['views_count', 'desc'],
            'rated' => ['rating', 'desc'],
        ];

        $sort = $filters['sort'] ?? 'newest';
        if (isset($sortOptions[$sort])) {
            $query->orderBy($sortOptions[$sort][0], $sortOptions[$sort][1]);
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    protected function uploadProductImages(Product $product, array $images): void
    {
        foreach ($images as $index => $image) {
            $uploaded = $this->imageService->upload($image, 'products/' . $product->id, [
                'width' => 800,
                'height' => 800,
            ]);

            $thumbnail = $this->imageService->createThumbnail($image, 150, 150);

            ProductImage::create([
                'product_id' => $product->id,
                'path' => $uploaded['path'],
                'url' => $uploaded['url'],
                'thumb_url' => $thumbnail['url'] ?? $uploaded['url'],
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }
    }

    public function getProductBySlug(string $slug): ?Product
    {
        return Product::where('slug', $slug)
            ->with('images', 'brand', 'vendor', 'categories', 'tags', 'attributes.attribute', 'attributes.attributeValue', 'variants')
            ->first();
    }

    public function updateRating(Product $product): void
    {
        $ratings = $product->reviews()->where('status', 'approved')->pluck('rating');
        $avgRating = $ratings->avg();
        $product->update([
            'rating' => $avgRating,
            'rating_count' => $ratings->count(),
        ]);
    }
}
