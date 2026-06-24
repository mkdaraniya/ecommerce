<?php

namespace App\Http\Controllers\Vendor;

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
use App\Events\ProductCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->vendor->products()
            ->with(['categories', 'brand', 'images'])
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $attributes = Attribute::active()->with('values')->get();
        return view('vendor.products.form', compact('categories', 'brands', 'attributes'));
    }

    public function store(Request $request)
    {
        $vendor = auth()->user()->vendor;

        $productCount = $vendor->products()->count();
        $maxProducts = config('marketplace.vendor.max_products', 10);

        if ($productCount >= $maxProducts) {
            return back()->withErrors(['name' => "You have reached the maximum limit of {$maxProducts} products. Please delete existing products to add new ones."])->withInput();
        }

        $request->validate([
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'sku' => 'required|string|max:100|unique:products',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'track_inventory' => 'boolean',
            'type' => 'required|in:simple,variable,bundle,virtual,downloadable',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array|max:' . config('marketplace.product.max_images', 5),
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'nullable|in:draft,active,inactive',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_bestseller' => 'boolean',
            'attribute_names' => 'nullable|array',
            'attribute_names.*' => 'nullable|string|max:255',
            'attribute_values' => 'nullable|array',
            'attribute_values.*' => 'nullable|string',
            'has_variants' => 'boolean',
            'variants' => 'nullable|json',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string|max:255',
        ]);

        $data = $request->except(['categories', 'images', 'featured_image', 'attribute_names', 'attribute_values', 'has_variants', 'variants']);
        $data['vendor_id'] = $vendor->id;
        $data['status'] = $request->input('status', 'draft');
        $data['slug'] = generateUniqueSlug(Product::class, $data['slug'] ?? $data['name']);

        if ($request->has('track_inventory')) {
            $data['track_inventory'] = $request->boolean('track_inventory');
        }

        $product = Product::create($data);

        if ($request->filled('categories')) {
            $product->categories()->sync($request->categories);
        }

        $this->syncProductImages($product, $request);
        $this->syncProductAttributes($product, $request);
        $this->syncProductVariants($product, $request);

        event(new ProductCreated($product));

        return redirect()->route('vendor.products.index')->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = auth()->user()->vendor->products()
            ->with(['categories', 'images', 'variants.attributes.attribute', 'variants.attributes.attributeValue', 'attributes.values.attributeValue'])
            ->findOrFail($id);

        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $attributes = Attribute::active()->with('values')->get();

        return view('vendor.products.form', compact('product', 'categories', 'brands', 'attributes'));
    }

    public function update(Request $request, $id)
    {
        $product = auth()->user()->vendor->products()->findOrFail($id);

        $request->validate([
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $id,
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'sku' => 'required|string|max:100|unique:products,sku,' . $id,
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'track_inventory' => 'boolean',
            'type' => 'required|in:simple,variable,bundle,virtual,downloadable',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array|max:' . config('marketplace.product.max_images', 5),
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'nullable|in:draft,active,inactive',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_bestseller' => 'boolean',
            'attribute_names' => 'nullable|array',
            'attribute_names.*' => 'nullable|string|max:255',
            'attribute_values' => 'nullable|array',
            'attribute_values.*' => 'nullable|string',
            'has_variants' => 'boolean',
            'variants' => 'nullable|json',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string|max:255',
        ]);

        $data = $request->except(['categories', 'images', 'featured_image', 'attribute_names', 'attribute_values', 'has_variants', 'variants']);
        $data['status'] = $request->input('status', 'draft');
        if ($request->filled('slug')) {
            $data['slug'] = generateUniqueSlug(Product::class, $request->slug, $id);
        } else {
            unset($data['slug']);
        }

        if ($request->has('track_inventory')) {
            $data['track_inventory'] = $request->boolean('track_inventory');
        }

        $product->update($data);

        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        }

        $this->syncProductImages($product, $request);
        $this->syncProductAttributes($product, $request);
        $this->syncProductVariants($product, $request);

        return redirect()->route('vendor.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $product = auth()->user()->vendor->products()->findOrFail($id);
            foreach ($product->images as $image) {
                if ($image->image) {
                    Storage::disk('public')->delete($image->image);
                }
                if ($image->thumbnail) {
                    Storage::disk('public')->delete($image->thumbnail);
                }
            }
            $product->delete();
            return $this->successResponse(null, 'Product deleted successfully');
        });
    }

    public function deleteImage($id)
    {
        $image = ProductImage::whereHas('product', function ($q) {
            $q->where('vendor_id', auth()->user()->vendor->id);
        })->findOrFail($id);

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
            $existingCount = $product->images()->where('is_default', false)->count();
            $newImages = $request->file('images');
            $totalAfterAdd = $existingCount + count($newImages);
            $maxImages = config('marketplace.product.max_images', 5);

            if ($totalAfterAdd > $maxImages) {
                throw new \Illuminate\Validation\ValidationException(
                    validator([], []),
                    __('A maximum of :max images are allowed.', ['max' => $maxImages])
                );
            }

            $lastOrder = $product->images()->max('display_order') ?? 0;
            foreach ($newImages as $index => $file) {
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
        if (!$request->has('attribute_names') || !$request->has('attribute_values')) {
            return;
        }

        $names = $request->input('attribute_names', []);
        $values = $request->input('attribute_values', []);

        $product->attributes()->delete();

        foreach ($names as $index => $name) {
            $name = trim($name);
            if (empty($name) || !isset($values[$index])) {
                continue;
            }

            $attr = Attribute::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'type' => 'select', 'status' => true]
            );

            if ($attr->name !== $name) {
                $attr->update(['name' => $name]);
            }

            $valueList = array_map('trim', explode(',', $values[$index]));
            $valueList = array_filter($valueList);

            $productAttr = ProductAttribute::create([
                'product_id' => $product->id,
                'attribute_id' => $attr->id,
                'display_order' => $index,
            ]);

            foreach ($valueList as $order => $val) {
                $attrValue = AttributeValue::firstOrCreate(
                    ['attribute_id' => $attr->id, 'slug' => Str::slug($val)],
                    ['value' => $val, 'label' => $val, 'display_order' => $order]
                );

                ProductAttributeValue::create([
                    'product_attribute_id' => $productAttr->id,
                    'attribute_value_id' => $attrValue->id,
                    'product_id' => $product->id,
                ]);
            }
        }
    }

    protected function syncProductVariants($product, Request $request)
    {
        $product->variants()->delete();

        $variants = $request->filled('variants') ? json_decode($request->variants, true) : null;

        if (empty($variants) || !is_array($variants)) {
            $product->update(['has_variants' => false, 'type' => 'simple']);
            return;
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
}
