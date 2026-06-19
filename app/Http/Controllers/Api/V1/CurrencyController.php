<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index()
    {
        $currencies = Currency::active()->get();
        return response()->json(['success' => true, 'data' => $currencies]);
    }

    public function set(Request $request)
    {
        $request->validate(['code' => 'required|string|exists:currencies,code']);

        session(['currency' => $request->code]);

        return response()->json(['success' => true, 'message' => 'Currency changed']);
    }
}
