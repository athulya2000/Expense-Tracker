<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense;
use App\Models\Category;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;

class ExpenseController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Expense::with('category')
        ->where('user_id', Auth::id());

    // Filter by category
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    // Filter by date range
    if ($request->filled('from')) {
        $query->whereDate('expense_date', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('expense_date', '<=', $request->to);
    }

    $expenses = $query->latest('expense_date')->paginate(15);

    $categories = Category::orderBy('name')->get();

    return view('expenses.index', compact(
        'expenses',
        'categories'
    ));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('expenses.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExpenseRequest $request)
    {
        Expense::create([
            'user_id'      => Auth::id(),
            'category_id'  => $request->category_id,
            'amount'       => $request->amount,
            'description'  => $request->description,
            'expense_date' => $request->expense_date,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with(
                'success',
                'Expense added successfully.'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $expense = Expense::where('user_id',Auth::id())->findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('expenses.edit', compact('expense','categories'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request,string $id) {
        $expense = Expense::where('user_id',Auth::id())->findOrFail($id);

        $expense->update([
            'category_id'  => $request->category_id,
            'amount'       => $request->amount,
            'description'  => $request->description,
            'expense_date' => $request->expense_date,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success','Expense updated successfully.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $expense = Expense::where('user_id',Auth::id())->findOrFail($id);
        $expense->delete();

        return redirect()->route('expenses.index')->with( 'success', 'Expense deleted successfully.' );
    }
}
