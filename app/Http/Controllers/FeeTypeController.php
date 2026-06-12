<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use Illuminate\Http\Request;

class FeeTypeController extends Controller
{
    public function index()
    {
        $feeTypes = FeeType::latest()->paginate(10);

        return view('fee-types.index', compact('feeTypes'));
    }

    public function create()
    {
        return view('fee-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'period_type' => 'required|in:monthly,yearly,once',
            'amount' => 'required|numeric|min:0',
            'level' => 'nullable|string|max:100',
        ]);

        FeeType::create([
            'name' => $request->name,
            'period_type' => $request->period_type,
            'amount' => $request->amount,
            'level' => $request->level,
            'is_active' => true,
        ]);

        return redirect()->route('fee-types.index')->with('success', 'Jenis tagihan berhasil ditambahkan.');
    }

    public function edit(FeeType $feeType)
    {
        return view('fee-types.edit', compact('feeType'));
    }

    public function update(Request $request, FeeType $feeType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'period_type' => 'required|in:monthly,yearly,once',
            'amount' => 'required|numeric|min:0',
            'level' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $feeType->update([
            'name' => $request->name,
            'period_type' => $request->period_type,
            'amount' => $request->amount,
            'level' => $request->level,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('fee-types.index')->with('success', 'Jenis tagihan berhasil diperbarui.');
    }

    public function destroy(FeeType $feeType)
    {
        $feeType->delete();

        return redirect()->route('fee-types.index')->with('success', 'Jenis tagihan berhasil dihapus.');
    }
}
