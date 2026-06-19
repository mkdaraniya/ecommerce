<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index()
    {
        $currencies = Currency::latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.currencies.index', compact('currencies'));
    }

    public function create()
    {
        return view('admin.currencies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:3|unique:currencies',
            'symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'decimal_places' => 'required|integer|min:0|max:4',
            'symbol_position' => 'required|in:left,right',
            'is_active' => 'boolean',
        ]);

        Currency::create($request->all());

        return redirect()->route('admin.currencies.index')->with('success', 'Currency created successfully');
    }

    public function edit($id)
    {
        $currency = Currency::findOrFail($id);
        return view('admin.currencies.edit', compact('currency'));
    }

    public function update(Request $request, $id)
    {
        $currency = Currency::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:3|unique:currencies,code,' . $id,
            'symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'decimal_places' => 'required|integer|min:0|max:4',
            'symbol_position' => 'required|in:left,right',
            'is_active' => 'boolean',
        ]);

        if ($request->boolean('is_base') && !$currency->is_base) {
            Currency::where('is_base', true)->update(['is_base' => false]);
        }

        $currency->update($request->all());

        return redirect()->route('admin.currencies.index')->with('success', 'Currency updated successfully');
    }

    public function destroy($id)
    {
        $currency = Currency::findOrFail($id);
        if ($currency->is_base) {
            return back()->with('error', 'Cannot delete base currency');
        }
        $currency->delete();
        return redirect()->route('admin.currencies.index')->with('success', 'Currency deleted successfully');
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
