<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttribute;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Vendor;
use App\Events\ProductCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['vendor', 'categories', 'brand']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('vendor')) {
            $query->where('vendor_id', $request->vendor);
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'price', 'stock_qty', 'sold_count', 'status', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        $products = $query->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $vendors = Vendor::active()->verified()->get();
        $attributes = Attribute::active()->with('values')->get();
        return view('admin.products.form', compact('categories', 'brands', 'vendors', 'attributes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|max:100|unique:products',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'type' => 'required|in:simple,variable,bundle,virtual,downloadable',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|in:draft,active,inactive',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_bestseller' => 'boolean',
            'track_inventory' => 'boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except([
            'categories', '_token', '_method', 'featured_image', 'images',
            'selected_attributes', 'use_for_variations', 'attribute_values',
            'has_variants', 'variants', 'variant_names', 'variant_skus',
            'variant_prices', 'variant_compare_prices', 'variant_stocks',
            'variant_weights', 'variant_value_ids', 'tags', 'dimensions', 'meta_keywords',
        ]);
        $data['is_stock_tracked'] = $request->boolean('track_inventory');

        if (empty($data['slug'])) {
            $data['slug'] = generateUniqueSlug(Product::class, $data['name']);
        } else {
            $data['slug'] = generateUniqueSlug(Product::class, $data['slug']);
        }

        $product = Product::create($data);

        $categoryId = $request->input('category_id');
        if (!empty($categoryId)) {
            $product->categories()->sync([$categoryId]);
        } else {
            $product->categories()->detach();
        }

        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];
            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = \App\Models\Tag::firstOrCreate(['name' => $tagName, 'slug' => \Illuminate\Support\Str::slug($tagName)]);
                    $tagIds[] = $tag->id;
                }
            }
            $product->tags()->sync($tagIds);
        }

        $this->syncProductAttributes($product, $request);
        $this->syncProductVariants($product, $request);
        $this->syncProductImages($product, $request);

        event(new ProductCreated($product));

        return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = Product::with(['categories', 'variants.attributes.attribute', 'variants.attributes.attributeValue', 'images', 'attributes.values.attributeValue'])->findOrFail($id);
        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $vendors = Vendor::active()->verified()->get();
        $attributes = Attribute::active()->with('values')->get();
        return view('admin.products.form', compact('product', 'categories', 'brands', 'vendors', 'attributes'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $id,
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $id,
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'type' => 'required|in:simple,variable,bundle,virtual,downloadable',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|in:draft,active,inactive',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_bestseller' => 'boolean',
            'track_inventory' => 'boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except([
            'categories', '_token', '_method', 'featured_image', 'images',
            'selected_attributes', 'use_for_variations', 'attribute_values',
            'has_variants', 'variants', 'variant_names', 'variant_skus',
            'variant_prices', 'variant_compare_prices', 'variant_stocks',
            'variant_weights', 'variant_value_ids', 'tags', 'dimensions', 'meta_keywords',
        ]);
        $data['is_stock_tracked'] = $request->boolean('track_inventory');

        if ($request->filled('slug')) {
            $data['slug'] = generateUniqueSlug(Product::class, $request->slug, $id);
        } else {
            unset($data['slug']);
        }

        $product->update($data);

        $categoryId = $request->input('category_id');
        if (!empty($categoryId)) {
            $product->categories()->sync([$categoryId]);
        } else {
            $product->categories()->detach();
        }

        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];
            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = \App\Models\Tag::firstOrCreate(['name' => $tagName, 'slug' => \Illuminate\Support\Str::slug($tagName)]);
                    $tagIds[] = $tag->id;
                }
            }
            $product->tags()->sync($tagIds);
        }

        $this->syncProductAttributes($product, $request);
        $this->syncProductVariants($product, $request);
        $this->syncProductImages($product, $request);

        return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $product = Product::findOrFail($id);
            $product->delete();
            return $this->successResponse(null, 'Product deleted successfully');
        });
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);

        if ($image->image) {
            Storage::disk('public')->delete($image->image);
        }
        if ($image->thumbnail) {
            Storage::disk('public')->delete($image->thumbnail);
        }

        $image->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Image deleted']);
        }

        return back()->with('success', 'Image deleted');
    }

    protected function syncProductImages($product, Request $request)
    {
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('products', 'public');

            $existing = $product->images()->where('is_default', true)->first();
            if ($existing && $existing->image) {
                Storage::disk('public')->delete($existing->image);
                if ($existing->thumbnail) {
                    Storage::disk('public')->delete($existing->thumbnail);
                }
            }

            $product->images()->updateOrCreate(
                ['is_default' => true],
                ['image' => $path, 'display_order' => 0]
            );
        }

        if ($request->hasFile('images')) {
            $lastOrder = $product->images()->max('display_order') ?? 0;
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    'display_order' => $lastOrder + $index + 1,
                ]);
            }
        }
    }

    protected function syncProductAttributes($product, Request $request)
    {
        $product->attributes()->delete();

        if (!$request->has('selected_attributes')) {
            return;
        }

        $useForVariations = $request->input('use_for_variations', []);
        $attrValues = $request->input('attribute_values', []);

        foreach ($request->input('selected_attributes', []) as $index => $attrId) {
            $attr = Attribute::find($attrId);
            if (!$attr) {
                continue;
            }

            $productAttr = ProductAttribute::create([
                'product_id' => $product->id,
                'attribute_id' => $attr->id,
                'is_used_for_variations' => !empty($useForVariations[$attrId]),
                'is_visible_on_product_page' => true,
                'display_order' => $index,
            ]);

            $valueIds = $attrValues[$attrId] ?? [];
            foreach ($valueIds as $valueId) {
                if (AttributeValue::where('id', $valueId)->where('attribute_id', $attr->id)->exists()) {
                    ProductAttributeValue::create([
                        'product_attribute_id' => $productAttr->id,
                        'attribute_value_id' => $valueId,
                        'product_id' => $product->id,
                    ]);
                }
            }
        }
    }

    protected function syncProductVariants($product, Request $request)
    {
        $product->variants()->delete();

        $variants = $request->filled('variants') ? json_decode($request->variants, true) : null;

        if (empty($variants) || !is_array($variants)) {
            // No explicit variants submitted — try auto-generating from variation attributes
            $variants = $this->autoGenerateVariants($product, $request);
            if (empty($variants)) {
                $product->update(['has_variants' => false, 'type' => 'simple']);
                return;
            }
        }

        $product->update(['has_variants' => true, 'type' => 'variable']);

        foreach ($variants as $index => $variant) {
            $pv = ProductVariant::create([
                'product_id' => $product->id,
                'name' => $variant['name'] ?? null,
                'sku' => $variant['sku'] ?? null,
                'price' => !empty($variant['price']) ? $variant['price'] : $product->price,
                'compare_price' => $variant['compare_price'] ?? null,
                'cost_price' => $variant['cost_price'] ?? null,
                'stock_qty' => $variant['stock'] ?? $variant['stock_qty'] ?? 0,
                'weight' => $variant['weight'] ?? null,
                'is_default' => $index === 0,
                'is_active' => true,
                'sort_order' => $index,
            ]);

            if (!empty($variant['value_ids'])) {
                foreach ($variant['value_ids'] as $mapping) {
                    ProductVariantAttribute::create([
                        'variant_id' => $pv->id,
                        'attribute_id' => $mapping['attribute_id'],
                        'attribute_value_id' => $mapping['value_id'],
                    ]);
                }
            }
        }
    }

    protected function autoGenerateVariants($product, Request $request): array
    {
        $useForVariations = $request->input('use_for_variations', []);
        $attrValues = $request->input('attribute_values', []);
        $selectedAttrs = $request->input('selected_attributes', []);

        $attrValueLists = [];
        foreach ($selectedAttrs as $attrId) {
            if (empty($useForVariations[$attrId])) {
                continue;
            }
            $values = $attrValues[$attrId] ?? [];
            $values = array_filter($values);
            if (empty($values)) {
                continue;
            }
            $attr = Attribute::find($attrId);
            if (!$attr) {
                continue;
            }
            $resolved = [];
            foreach ($values as $valueId) {
                $av = AttributeValue::where('id', $valueId)->where('attribute_id', $attrId)->first();
                if ($av) {
                    $resolved[] = [
                        'attribute_id' => $attrId,
                        'value_id' => $av->id,
                        'label' => $av->label ?: $av->value,
                    ];
                }
            }
            if (!empty($resolved)) {
                $attrValueLists[] = $resolved;
            }
        }

        if (count($attrValueLists) < 1) {
            return [];
        }

        $combinations = $this->cartesianProduct($attrValueLists);
        $baseSku = $request->input('sku', '');
        $basePrice = $request->input('price', 0);

        $variants = [];
        foreach ($combinations as $index => $combo) {
            $labels = array_column($combo, 'label');
            $name = implode(' / ', $labels);
            $skuSuffix = implode('-', array_map(function ($l) { return strtoupper(substr($l, 0, 3)); }, $labels));
            $valueIds = [];
            foreach ($combo as $v) {
                $valueIds[] = [
                    'attribute_id' => $v['attribute_id'],
                    'value_id' => $v['value_id'],
                ];
            }

            $variants[] = [
                'name' => $name,
                'sku' => $baseSku ? $baseSku . '-' . $skuSuffix : '',
                'price' => $basePrice,
                'compare_price' => null,
                'stock' => 0,
                'weight' => null,
                'value_ids' => $valueIds,
            ];
        }

        return $variants;
    }

    protected function cartesianProduct(array $arrays): array
    {
        return array_reduce($arrays, function ($acc, $arr) {
            $result = [];
            foreach ($acc as $a) {
                foreach ($arr as $v) {
                    $result[] = array_merge($a, [$v]);
                }
            }
            return $result;
        }, [[]]);
    }
}
