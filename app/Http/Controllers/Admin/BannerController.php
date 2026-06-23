<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getBannerDataTable(Banner::query(), $request);
        }

        return view('admin.banners.index');
    }

    protected function getBannerDataTable($query, Request $request)
    {
        $draw = $request->get('draw', 1);
        $start = $request->get('start', 0);
        $length = $request->get('length', 25);
        $order = $request->get('order', []);
        $search = $request->get('search', []);
        $searchValue = $search['value'] ?? '';

        $recordsTotal = $query->count();

        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('title', 'like', "%{$searchValue}%")
                  ->orWhere('position', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'title', 'position', 'sort_order', 'is_active'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($banner) {
            $placeholder = 'https://placehold.co/60x40/e2e8f0/64748b?text=Banner';
            $image = $banner->image
                ? '<img src="' . asset('storage/' . $banner->image) . '" style="width:60px;height:40px;object-fit:cover;" class="rounded" onerror="this.onerror=null;this.src=\'' . $placeholder . '\'">'
                : '<img src="' . $placeholder . '" style="width:60px;height:40px;object-fit:cover;" class="rounded">';

            return [
                'id' => $banner->id,
                'image' => $image,
                'title' => '<span class="fw-semibold">' . e($banner->title ?? 'Untitled') . '</span>',
                'position' => '<span class="badge bg-info badge-status">' . e($banner->position ?? 'N/A') . '</span>',
                'sort_order' => $banner->sort_order ?? 0,
                'is_active' => $this->getBooleanBadge($banner->is_active),
                'actions' => $this->getActionButtons(
                    route('admin.banners.edit', $banner->id),
                    route('admin.banners.destroy', $banner->id)
                ),
            ];
        });

        return response()->json([
            'draw' => (int) $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ]);
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $positions = ['home_top', 'home_middle', 'home_bottom', 'sidebar', 'category_top', 'product_page'];
            $html = view('admin.banners.form', compact('positions'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $data = $request->validate([
                'title' => 'nullable|string|max:255',
                'subtitle' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'link' => 'nullable|url|max:500',
                'button_text' => 'nullable|string|max:100',
                'position' => 'required|string|max:100',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'boolean',
                'starts_at' => 'nullable|date',
                'expires_at' => 'nullable|date|after:starts_at',
            ]);

            $bannerData = $request->except(['image', 'mobile_image']);

            if ($request->hasFile('image')) {
                $bannerData['image'] = $request->file('image')->store('banners', 'public');
            }
            if ($request->hasFile('mobile_image')) {
                $bannerData['mobile_image'] = $request->file('mobile_image')->store('banners', 'public');
            }

            $banner = Banner::create($bannerData);

            return $this->successResponse($banner, 'Banner created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $banner = Banner::findOrFail($id);
            $positions = ['home_top', 'home_middle', 'home_bottom', 'sidebar', 'category_top', 'product_page'];
            $html = view('admin.banners.form', compact('banner', 'positions'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $banner = Banner::findOrFail($id);

            $data = $request->validate([
                'title' => 'nullable|string|max:255',
                'subtitle' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'link' => 'nullable|url|max:500',
                'button_text' => 'nullable|string|max:100',
                'position' => 'required|string|max:100',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'boolean',
                'starts_at' => 'nullable|date',
                'expires_at' => 'nullable|date|after:starts_at',
            ]);

            $bannerData = $request->except(['image', 'mobile_image']);

            if ($request->hasFile('image')) {
                $bannerData['image'] = $request->file('image')->store('banners', 'public');
            }
            if ($request->hasFile('mobile_image')) {
                $bannerData['mobile_image'] = $request->file('mobile_image')->store('banners', 'public');
            }

            $banner->update($bannerData);

            return $this->successResponse($banner, 'Banner updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            Banner::findOrFail($id)->delete();
            return $this->successResponse(null, 'Banner deleted successfully');
        });
    }
}
