<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTableData(
                Attribute::withCount('values'),
                $request,
                ['id', 'name', 'type', 'values_count', 'sort_order', 'status'],
                ['name'],
                function ($attribute) {
                    $attribute->sort_order = $attribute->display_order;
                    $attribute->type_html = '<span class="badge bg-info badge-status">' . ucfirst($attribute->type) . '</span>';
                    $attribute->values_count = $attribute->values_count ?? 0;
                    $attribute->status_html = $attribute->status
                        ? '<span class="badge bg-success badge-status">Active</span>'
                        : '<span class="badge bg-secondary badge-status">Inactive</span>';
                    $attribute->actions = '<div class="d-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.attributes.edit', $attribute->id) . '" data-title="Edit Attribute"><i class="bi bi-pencil"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.attributes.destroy', $attribute->id) . '" data-table="attributes-table" data-message="Delete this attribute?"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                    return $attribute;
                }
            );
        }

        return view('admin.attributes.index');
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $types = ['text', 'select', 'color', 'image', 'number'];
            $html = view('admin.attributes.form', compact('types'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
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
                $valuesInput = is_array($request->values) ? $request->values : array_map(function ($v) {
                    return ['value' => trim($v)];
                }, array_filter(explode("\n", $request->values), 'trim'));
                foreach ($valuesInput as $index => $value) {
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

            return $this->successResponse($attribute, 'Attribute created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $attribute = Attribute::with('values')->findOrFail($id);
            $types = ['text', 'select', 'color', 'image', 'number'];
            $html = view('admin.attributes.form', compact('attribute', 'types'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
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
                $valuesInput = is_array($request->values) ? $request->values : array_map(function ($v) {
                    return ['value' => trim($v)];
                }, array_filter(explode("\n", $request->values), 'trim'));
                foreach ($valuesInput as $index => $value) {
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

            return $this->successResponse($attribute, 'Attribute updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $attribute = Attribute::findOrFail($id);
            $attribute->values()->delete();
            $attribute->delete();
            return $this->successResponse(null, 'Attribute deleted successfully');
        });
    }
}
