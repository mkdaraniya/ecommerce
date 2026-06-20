<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTableData(
                Currency::query(),
                $request,
                ['id', 'name', 'code', 'symbol', 'exchange_rate', 'is_base', 'is_active'],
                ['name', 'code'],
                function ($currency) {
                    $currency->is_default_html = $currency->is_base
                        ? '<span class="badge bg-success badge-status">Default</span>'
                        : '';
                    $currency->status_html = $currency->is_active
                        ? '<span class="badge bg-success badge-status">Active</span>'
                        : '<span class="badge bg-secondary badge-status">Inactive</span>';
                    $currency->actions = '<div class="d-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.currencies.edit', $currency->id) . '" data-title="Edit Currency"><i class="bi bi-pencil"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.currencies.destroy', $currency->id) . '" data-table="currencies-table" data-message="Delete this currency?"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                    return $currency;
                }
            );
        }

        return view('admin.currencies.index');
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $html = view('admin.currencies.form')->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:3|unique:currencies',
                'symbol' => 'required|string|max:10',
                'exchange_rate' => 'required|numeric|min:0',
                'decimal_places' => 'required|integer|min:0|max:4',
                'symbol_position' => 'required|in:left,right',
                'is_active' => 'boolean',
                'is_default' => 'boolean',
            ]);

            if ($request->boolean('is_default')) {
                Currency::where('is_base', true)->update(['is_base' => false]);
            }

            $data = $request->except(['is_default']);
            $data['is_base'] = $request->boolean('is_default');
            Currency::create($data);

            return $this->successResponse(null, 'Currency created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $currency = Currency::findOrFail($id);
            $html = view('admin.currencies.form', compact('currency'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $currency = Currency::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:3|unique:currencies,code,' . $id,
                'symbol' => 'required|string|max:10',
                'exchange_rate' => 'required|numeric|min:0',
                'decimal_places' => 'required|integer|min:0|max:4',
                'symbol_position' => 'required|in:left,right',
                'is_active' => 'boolean',
                'is_default' => 'boolean',
            ]);

            if ($request->boolean('is_default') && !$currency->is_base) {
                Currency::where('is_base', true)->update(['is_base' => false]);
            }

            $data = $request->except(['is_default']);
            $data['is_base'] = $request->boolean('is_default');
            $currency->update($data);

            return $this->successResponse(null, 'Currency updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $currency = Currency::findOrFail($id);
            if ($currency->is_base) {
                return $this->errorResponse('Cannot delete base currency', 400);
            }
            $currency->delete();
            return $this->successResponse(null, 'Currency deleted successfully');
        });
    }

    public function updateRates()
    {
        try {
            $baseCurrency = Currency::where('is_base', true)->first();
            if (!$baseCurrency) {
                return back()->with('error', 'No base currency set');
            }

            $response = file_get_contents("https://api.exchangeratesapi.io/latest?base={$baseCurrency->code}");
            $data = json_decode($response, true);

            if (isset($data['rates'])) {
                foreach ($data['rates'] as $code => $rate) {
                    Currency::where('code', $code)->update(['exchange_rate' => $rate]);
                }
            }

            return back()->with('success', 'Exchange rates updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update exchange rates: ' . $e->getMessage());
        }
    }
}
