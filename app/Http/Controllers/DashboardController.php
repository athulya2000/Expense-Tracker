<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $now = Carbon::now();

        // This month
        $totalThisMonth = Expense::where('user_id', $userId)
            ->whereMonth('expense_date', $now->month)
            ->whereYear('expense_date', $now->year)
            ->sum('amount');

        // This week
        $totalThisWeek = Expense::where('user_id', $userId)
            ->whereBetween('expense_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->sum('amount');

        // Average daily
        $daysInMonth = Carbon::now()->daysInMonth;
        $averageDaily = $daysInMonth > 0 ? $totalThisMonth / $daysInMonth : 0;

        // Recent expenses
        $recentExpenses = Expense::with('category')
            ->where('user_id', $userId)
            ->latest('expense_date')
            ->limit(5)
            ->get();

        // Top categories
        $topCategories = Expense::where('user_id', $userId)
            ->selectRaw('category_id, SUM(amount) as total')
            ->whereMonth('expense_date', $now->month)
            ->whereYear('expense_date', $now->year)
            ->groupBy('category_id')
            ->with('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Monthly trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $total = Expense::where('user_id', $userId)
                ->whereMonth('expense_date', $month->month)
                ->whereYear('expense_date', $month->year)
                ->sum('amount');

            $monthlyTrend[] = [
                'month' => $month->format('M'),
                'total' => $total,
            ];
        }

        return view('dashboard', compact(
            'totalThisMonth',
            'totalThisWeek',
            'averageDaily',
            'recentExpenses',
            'topCategories',
            'monthlyTrend'
        ));
    }
}
