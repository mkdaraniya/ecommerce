<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::withCount('values')->latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.attributes.index', compact('attributes'));
    }

    public function create()
    {
        $types = ['text', 'select', 'color', 'image', 'number'];
        return view('admin.attributes.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:attributes',
            'slug' => 'nullable|string|max:255|unique:attributes',
            'type' => 'required|string|in:text,select,color,image,number',
            'is_global' => 'boolean',
            'is_filterable' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'boolean',
        ]);

        $data = $request->all();
        $data['slug'] = $request->slug ?? Str::slug($request->name);

        $attribute = Attribute::create($data);

        if ($request->filled('values')) {
            foreach ($request->values as $index => $value) {
                if (!empty($value['value'])) {
                    AttributeValue::create([
                        'attribute_id' => $attribute->id,
                        'value' => $value['value'],
                        'label' => $value['label'] ?? $value['value'],
                        'color_code' => $value['color_code'] ?? null,
                        'image' => $value['image'] ?? null,
                        'sort_order' => $index,
                        'status' => true,
                    ]);
                }
            }
        }

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute created successfully');
    }

    public function edit($id)
    {
        $attribute = Attribute::with('values')->findOrFail($id);
        $types = ['text', 'select', 'color', 'image', 'number'];
        return view('admin.attributes.edit', compact('attribute', 'types'));
    }

    public function update(Request $request, $id)
    {
        $attribute = Attribute::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:attributes,name,' . $id,
            'slug' => 'nullable|string|max:255|unique:attributes,slug,' . $id,
            'type' => 'required|string|in:text,select,color,image,number',
            'is_global' => 'boolean',
            'is_filterable' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'boolean',
        ]);

        $data = $request->all();
        $data['slug'] = $request->slug ?? Str::slug($request->name);
        $attribute->update($data);

        if ($request->filled('values')) {
            $attribute->values()->delete();
            foreach ($request->values as $index => $value) {
                if (!empty($value['value'])) {
                    AttributeValue::create([
                        'attribute_id' => $attribute->id,
                        'value' => $value['value'],
                        'label' => $value['label'] ?? $value['value'],
                        'color_code' => $value['color_code'] ?? null,
                        'image' => $value['image'] ?? null,
                        'sort_order' => $index,
                        'status' => true,
                    ]);
                }
            }
        }

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute updated successfully');
    }

    public function destroy($id)
    {
        $attribute = Attribute::findOrFail($id);
        $attribute->values()->delete();
        $attribute->delete();
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute deleted successfully');
    }
}
