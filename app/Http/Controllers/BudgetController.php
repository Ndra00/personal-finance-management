<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Budget;
use App\Models\Transaction;

class BudgetController extends Controller
{
    /**
     * Menampilkan daftar budget dan kategori.
     */
    public function index(Request $request) // <-- PERBAIKAN 1: Tambah Request $request
    {
        $user = Auth::user();

        $currentMonth = (int) $request->input('month', now()->month);
        $currentYear = (int) $request->input('year', now()->year);

        $categories = \App\Models\Category::where('user_id', $user->id)
                    ->where('type', 'expense')
                    ->get();

        $budgets = \App\Models\Budget::with('category')->where('user_id', $user->id)->get();

        foreach ($budgets as $budget) {
            $budget->terpakai_bulan_ini = \App\Models\Transaction::where('user_id', $user->id)
                ->where('category_id', $budget->category_id)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', $currentYear)
                ->sum('amount');
        }

        // PERBAIKAN 2: Hanya pakai 1 return view yang benar di dalam fungsi
        return view('budgets.index', compact('budgets', 'categories', 'currentMonth', 'currentYear'));
    }

    /**
     * Menyimpan budget baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'limit_amount' => 'required|numeric|min:1',
        ]);

        $user = Auth::user();

        // Cek apakah budget untuk kategori ini sudah ada agar tidak duplikat
        $existingBudget = $user->budgets()->where('category_id', $request->category_id)->first();
        
        if ($existingBudget) {
            return back()->with('error', 'Budget untuk kategori ini sudah ada. Silakan edit budget yang tersedia.');
        }

        $user->budgets()->create([
            'category_id'  => $request->category_id,
            'limit_amount' => $request->limit_amount,
            'spent_amount' => 0, // Default nilai awal
        ]);

        return back()->with('success', 'Budget berhasil dibuat!');
    }

    /**
     * Menyimpan kategori baru via AJAX dari Modal.
     */
    public function storeAjax(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:100',
                'type' => 'required|in:income,expense',
            ]);

            $category = auth()->user()->categories()->create([
                'name' => $request->name,
                'type' => $request->type,
            ]);

            return response()->json($category, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Menampilkan form edit budget.
     */
    public function edit($id)
    {
        $budget = Budget::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        return view('budgets.edit', compact('budget'));
    }

    /**
     * Mengupdate data budget.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'limit_amount' => 'required|numeric|min:1',
        ]);

        $budget = Budget::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $budget->update([
            'limit_amount' => $request->limit_amount,
        ]);

        return redirect()->route('budgets.index')->with('success', 'Limit Anggaran berhasil diperbarui!');
    }

    /**
     * Menghapus Anggaran (Fungsi tambahan untuk tombol Delete)
     */
    public function destroy($id)
    {
        $budget = Budget::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $budget->delete();

        return back()->with('success', 'Anggaran berhasil dihapus!');
    }
}