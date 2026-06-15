<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ReportController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $transactions = $user->transactions;

        return view('reports.index', compact('transactions'));
    }
}
