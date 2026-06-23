<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getSliderDataTable(Slider::query(), $request);
        }

        return view('admin.sliders.index');
    }

    protected function getSliderDataTable($query, Request $request)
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
                $q->where('title', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'title', 'sort_order', 'is_active'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($slider) {
            $placeholder = 'https://placehold.co/60x40/e2e8f0/64748b?text=Slider';
            $image = $slider->image
                ? '<img src="' . asset('storage/' . $slider->image) . '" style="width:60px;height:40px;object-fit:cover;" class="rounded" onerror="this.onerror=null;this.src=\'' . $placeholder . '\'">'
                : '<img src="' . $placeholder . '" style="width:60px;height:40px;object-fit:cover;" class="rounded">';

            return [
                'id' => $slider->id,
                'image' => $image,
                'title' => '<span class="fw-semibold">' . e($slider->title ?? 'Untitled') . '</span>',
                'sort_order' => $slider->sort_order ?? 0,
                'is_active' => $this->getBooleanBadge($slider->is_active),
                'actions' => $this->getActionButtons(
                    route('admin.sliders.edit', $slider->id),
                    route('admin.sliders.destroy', $slider->id)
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
            $html = view('admin.sliders.form')->render();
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
                'video_url' => 'nullable|url|max:500',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'boolean',
                'starts_at' => 'nullable|date',
                'expires_at' => 'nullable|date|after:starts_at',
            ]);

            $sliderData = $request->except(['image', 'mobile_image']);

            if ($request->hasFile('image')) {
                $sliderData['image'] = $request->file('image')->store('sliders', 'public');
            }
            if ($request->hasFile('mobile_image')) {
                $sliderData['mobile_image'] = $request->file('mobile_image')->store('sliders', 'public');
            }

            $slider = Slider::create($sliderData);

            return $this->successResponse($slider, 'Slider created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $slider = Slider::findOrFail($id);
            $html = view('admin.sliders.form', compact('slider'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $slider = Slider::findOrFail($id);

            $data = $request->validate([
                'title' => 'nullable|string|max:255',
                'subtitle' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'link' => 'nullable|url|max:500',
                'button_text' => 'nullable|string|max:100',
                'video_url' => 'nullable|url|max:500',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'boolean',
                'starts_at' => 'nullable|date',
                'expires_at' => 'nullable|date|after:starts_at',
            ]);

            $sliderData = $request->except(['image', 'mobile_image']);

            if ($request->hasFile('image')) {
                $sliderData['image'] = $request->file('image')->store('sliders', 'public');
            }
            if ($request->hasFile('mobile_image')) {
                $sliderData['mobile_image'] = $request->file('mobile_image')->store('sliders', 'public');
            }

            $slider->update($sliderData);

            return $this->successResponse($slider, 'Slider updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            Slider::findOrFail($id)->delete();
            return $this->successResponse(null, 'Slider deleted successfully');
        });
    }
}
