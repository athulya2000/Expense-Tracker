<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">📈 Reports</h2>
        </div>
    </x-slot>

    <div class="page-content-full">
        <!-- Filter Card -->
        <div class="card-full mb-4">
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap gap-4 items-end">
                <div class="form-group flex-1 min-w-150">
                    <label class="form-label">Month</label>
                    <select name="month" class="form-input">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0,0,0,$m,1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="form-group flex-1 min-w-150">
                    <label class="form-label">Year</label>
                    <select name="year" class="form-input">
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="form-group flex-1 min-w-150">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-input">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ $categoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                     Apply Filter
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary ml-2">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <div class="card-full" style="padding: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">
                    📊 Total Monthly Expense
                </div>
                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
                    ₹{{ number_format($totalMonthlyExpense, 2) }}
                </div>
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                    {{ date('F Y', mktime(0,0,0,$month,1,$year)) }}
                </div>
            </div>

            <div class="card-full" style="padding: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">
                    📅 Average Daily Expense
                </div>
                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
                    ₹{{ number_format($averageDailyExpense, 2) }}
                </div>
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                    Per day ({{ $month }}/{{ $year }})
                </div>
            </div>

            <div class="card-full" style="padding: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">
                    📈 Total Categories
                </div>
                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
                    {{ $monthlyCategoryExpenses->count() }}
                </div>
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                    Categories with expenses
                </div>
            </div>
        </div>

        <!-- Monthly Category Expenses -->
        <div class="card-full mb-4">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 600;">
                    📊 Total Expenses Per Category ({{ date('F Y', mktime(0,0,0,$month,1,$year)) }})
                </h3>
                <span style="font-size: 0.75rem; color: var(--text-muted);">
                    Total: ₹{{ number_format($totalMonthlyExpense, 2) }}
                </span>
            </div>

            @if($monthlyCategoryExpenses->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-border">
                                <th class="text-left py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Category</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Amount</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">% of Total</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyCategoryExpenses as $item)
                                <tr class="border-b border-border hover:bg-bg-elevated transition-colors">
                                    <td class="py-3 px-3">
                                        <span style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span>{{ $item->category->name }}</span>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-semibold" style="color: var(--accent);">
                                        ₹{{ number_format($item->total, 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-right" style="color: var(--text-secondary);">
                                        {{ $item->percentage }}%
                                    </td>
                                    <td class="py-3 px-3">
                                        <div style="width: 100px; height: 6px; background: var(--bg-elevated); border-radius: 3px; overflow: hidden; margin-left: auto;">
                                            <div style="height: 100%; background: var(--accent); border-radius: 3px; width: {{ $item->percentage }}%; transition: width 0.3s ease;"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p class="empty-state-title">No expenses found for this period</p>
                    <p class="empty-state-text">Try selecting a different month or category</p>
                </div>
            @endif
        </div>

        <!-- User Category Expenses -->
        <div class="card-full">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 600;">
                    📊 Total Expenses Per Category For Current User
                </h3>
                <span style="font-size: 0.75rem; color: var(--text-muted);">
                    Total: ₹{{ number_format($userCategoryExpenses->sum('total'), 2) }}
                </span>
            </div>

            @if($userCategoryExpenses->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-border">
                                <th class="text-left py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Category</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Amount</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">% of Total</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($userCategoryExpenses as $item)
                                <tr class="border-b border-border hover:bg-bg-elevated transition-colors">
                                    <td class="py-3 px-3">
                                        <span style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span>{{ $item->category->name }}</span>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-semibold" style="color: var(--accent);">
                                        ₹{{ number_format($item->total, 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-right" style="color: var(--text-secondary);">
                                        {{ $item->percentage }}%
                                    </td>
                                    <td class="py-3 px-3">
                                        <div style="width: 100px; height: 6px; background: var(--bg-elevated); border-radius: 3px; overflow: hidden; margin-left: auto;">
                                            <div style="height: 100%; background: var(--accent); border-radius: 3px; width: {{ $item->percentage }}%; transition: width 0.3s ease;"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p class="empty-state-title">No expenses found</p>
                    <p class="empty-state-text">Start tracking your expenses to see reports</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>