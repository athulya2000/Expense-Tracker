<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;
use Carbon\Carbon;
use Auth;
use DB;



class ReportController extends Controller
{
   public function index(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;
        $categoryId = $request->category_id;

        $categories = Category::orderBy('name')->get();

        /*
        |--------------------------------------------------------------------------
        | Total Expenses Per Category For Selected Month
        |--------------------------------------------------------------------------
        */
        $monthlyCategoryExpenses = Expense::select(
                'category_id',
                DB::raw('SUM(amount) as total')
            )
            ->with('category')
            ->where('user_id', Auth::id())
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year);

        if ($categoryId) {
            $monthlyCategoryExpenses->where(
                'category_id',
                $categoryId
            );
        }

        $monthlyCategoryExpenses = $monthlyCategoryExpenses
            ->groupBy('category_id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Total Monthly Expense
        |--------------------------------------------------------------------------
        */
        $totalMonthlyExpense = Expense::where(
                'user_id',
                Auth::id()
            )
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year);

        if ($categoryId) {
            $totalMonthlyExpense->where(
                'category_id',
                $categoryId
            );
        }

        $totalMonthlyExpense = $totalMonthlyExpense->sum('amount');
        $monthlyCategoryExpenses = $monthlyCategoryExpenses->map(function ($item) use ($totalMonthlyExpense) {
         $item->percentage = $totalMonthlyExpense > 0
                ? round(($item->total / $totalMonthlyExpense) * 100, 1)
                : 0;

            return $item;
        });

        /*
        |--------------------------------------------------------------------------
        | Average Daily Expense
        |--------------------------------------------------------------------------
        */

        $daysInMonth = Carbon::create(
            $year,
            $month
        )->daysInMonth;

        $averageDailyExpense =
            $daysInMonth > 0
                ? ($totalMonthlyExpense / $daysInMonth)
                : 0;

        /*
        |--------------------------------------------------------------------------
        | Total Expenses Per Category For User
        |--------------------------------------------------------------------------
        */

        $userCategoryExpenses = Expense::select(
                'category_id',
                DB::raw('SUM(amount) as total')
            )
            ->with('category')
            ->where('user_id', Auth::id());

        if ($categoryId) {
            $userCategoryExpenses->where(
                'category_id',
                $categoryId
            );
        }

        $userCategoryExpenses = $userCategoryExpenses
            ->groupBy('category_id')
            ->get();

        $userTotal = $userCategoryExpenses->sum('total');
        $userCategoryExpenses = $userCategoryExpenses->map(function ($item) use ($userTotal) {

            $item->percentage = $userTotal > 0
                ? round(($item->total / $userTotal) * 100, 1)
                : 0;

            return $item;
        });

        return view(
            'reports.index',
            compact(
                'month',
                'year',
                'categoryId',
                'categories',
                'monthlyCategoryExpenses',
                'totalMonthlyExpense',
                'averageDailyExpense',
                'userCategoryExpenses'
            )
        );
    }
}
