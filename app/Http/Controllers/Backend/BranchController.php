<?php

namespace App\Http\Controllers\Backend;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branchs = Branch::orderBy('id', 'desc')->get()->map(function ($branch) {
            $blockers = $branch->getDeletionBlockers();
            $branch->deletion_blockers = $blockers;
            $branch->can_delete = empty($blockers);
            return $branch;
        });
        return view('backend.pages.branch.index', compact('branchs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $branch = new Branch();
        $branch->name = $request->name;
        $branch->address = $request->address;
        $branch->email = $request->email;
        $branch->phone = $request->phone;
        $branch->shop_name = $request->shop_name;
        $branch->created_by = auth()->user()->id;
        $image = $request->file('logo');
        $branch->save();
        if ($image) {
            $imgName = date('YmdHi') . $image->getClientOriginalName();
            $image->move('uploads/logo/', $imgName);
            $branch->logo = $imgName;
            $branch->save();
        }

        session()->flash('success', __('Branch created successfully'));
        logActivity('Create Branch', "Branch '{$branch->name}' created", $branch);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $branch = Branch::find($id);
        $branch->name = $request->name;
        $branch->address = $request->address;
        $branch->email = $request->email;
        $branch->phone = $request->phone;
        $branch->shop_name = $request->shop_name;
        $branch->created_by = auth()->user()->id;
        $image = $request->file('logo');
        $branch->save();
        if ($image) {
            $imgName = date('YmdHi') . $image->getClientOriginalName();
            $image->move('uploads/logo/', $imgName);
            $branch->logo = $imgName;
            $branch->save();
        }


        session()->flash('success', __('Branch updated successfully'));
        logActivity('Update Branch', "Branch '{$branch->name}' updated", $branch);
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $branch = Branch::find($id);
        if (!$branch) {
            session()->flash('error', __('Branch not found.'));
            return back();
        }

        $blockers = $branch->getDeletionBlockers();
        if (!empty($blockers)) {
            $reasonList = implode(', ', $blockers);
            session()->flash('error', __("Cannot delete branch ':name' because it has existing records (:reasons).", [
                'name' => $branch->name,
                'reasons' => $reasonList,
            ]));
            return back();
        }

        try {
            $branchName = $branch->name;
            logActivity('Delete Branch', "Branch '{$branchName}' deleted", $branch);
            $branch->delete();

            if (session('branch_filter_id') == $id) {
                session()->forget('branch_filter_id');
            }
            if (session('branch_id') == $id) {
                session()->forget(['branch_id', 'branch_name']);
            }

            session()->flash('success', __('Branch deleted successfully'));
        } catch (\Illuminate\Database\QueryException $e) {
            session()->flash('error', __('Cannot delete this branch because it is referenced by other records in the system.'));
        }

        return back();
    }

    // public function switch(Request $request)
    // {
    //     $request->validate([
    //         'branch_id' => 'required|exists:branches,id'
    //     ]);

    //     Session::put('branch_id', $request->branch_id);

    //     return back()->with('success', 'Branch switched successfully!');
    // }

    public function switch(Request $request)
    {
        if (!can_switch_branch()) {
            session()->flash('error', __('Branch switching has been disabled.'));
            return back();
        }

        if ($request->branch_id) {
            session(['branch_filter_id' => $request->branch_id]);
            session(['branch_id' => $request->branch_id]);
            $branch = Branch::find($request->branch_id);
            if ($branch) {
                session(['branch_name' => $branch->name]);
            }
        } else {
            session()->forget('branch_filter_id');
        }
        return back(); // আগের পেইজে ফেরত যাবে
    }
}
