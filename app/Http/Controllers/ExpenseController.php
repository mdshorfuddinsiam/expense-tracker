<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;
use Auth;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $expenses = Expense::where('user_id', Auth::id())->latest()->get();
        return view('backend.expense.index', compact('expenses'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('backend.expense.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category_id' => 'required|exists:categories,id'
        ]);

        Expense::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense added successfully.');
    }

    public function monthlyReport()
    {
        $currentMonth = Carbon::now()->month;
        $expenses = Expense::where('user_id', Auth::id())
                    ->whereMonth('date', $currentMonth)
                    ->get()
                    ->groupBy(function($val) {
                        return $val->category->name;
                    });
        // dd($expenses);
        // dd($expenses->toArray());

        $report = [];
        $total = 0;
        foreach ($expenses as $category => $items) {
            $sum = $items->sum('amount');
            $report[$category] = $sum;
            $total += $sum;
        }

        return view('backend.expense.report', compact('report', 'total'));
    }
}
