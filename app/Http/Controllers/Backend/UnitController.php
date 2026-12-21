<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::orderBy('id', 'desc')->paginate(20);
        return view('backend.pages.unit.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'related_unit_id' => 'nullable|exists:units,id',
            'related_value' => $request->filled('related_unit_id') ? 'required|numeric|min:1' : 'nullable|numeric|min:1',
        ]);

        $unit = new Unit();
        $unit->name = $request->name;
        $unit->related_unit_id = $request->related_unit_id ?: null;
        $unit->related_sign = $request->related_unit_id ? ($request->related_sign ?: '*') : null;
        $unit->related_value = $request->related_unit_id ? $request->related_value : ($request->related_value ?: null);
        $unit->save();
        if ($unit) {
            session()->flash('success', __('Unit added successfully'));
            return back();
        } else {
            session()->flash('error', __('Unit could not be added'));
            return back();
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'related_unit_id' => 'nullable|exists:units,id|not_in:' . $id,
            'related_value' => $request->filled('related_unit_id') ? 'required|numeric|min:1' : 'nullable|numeric|min:1',
        ]);

        $unit = Unit::findOrFail($id);
        $syncedProducts = 0;
        $updatedBatches = 0;

        DB::transaction(function () use ($request, $unit, &$syncedProducts, &$updatedBatches) {
            $unit->name = $request->name;
            $unit->related_unit_id = $request->related_unit_id ?: null;
            $unit->related_sign = $request->related_unit_id ? ($request->related_sign ?: '*') : null;
            $unit->related_value = $request->related_unit_id ? $request->related_value : ($request->related_value ?: null);
            $unit->save();

            // Automatically recalculate purchase_items.stock_qty for all products using this unit
            $productIds = Product::where('unit_id', $unit->id)
                ->where('is_service', 0)
                ->pluck('id');

            foreach ($productIds as $productId) {
                $res = resyncProductStockQty($productId);
                if ($res['updated'] > 0) {
                    $syncedProducts++;
                    $updatedBatches += $res['updated'];
                }
            }
        });

        if ($updatedBatches > 0) {
            session()->flash('success', __('Unit updated and stock recalculated for :count product(s).', ['count' => $syncedProducts]));
        } else {
            session()->flash('success', __('Unit updated successfully'));
        }
        return back();
    }

    public function destroy(string $id)
    {
        //
        $unit = Unit::findOrFail($id);
        $unit->delete();
        session()->flash('success', __('Unit deleted successfully'));
        return back();
    }
}
