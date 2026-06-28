<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-2">
            <h2 class="text-xl font-semibold">💰 My Expenses</h2>
            <a href="{{ route('expenses.create') }}" class="btn btn-primary">
             Add Expense
            </a>
        </div>
    </x-slot>

    <div class="page-content-full">
        @if(session('success'))
            <div class="session-status mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Filters -->
        <div class="card-full mb-4">
            <form method="GET" action="{{ route('expenses.index') }}" class="flex flex-wrap gap-4 items-end">
                <div class="form-group flex-1 min-w-150">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-input">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                 {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group flex-1 min-w-150">
                    <label class="form-label">From</label>
                    <input type="date" name="from" class="form-input" value="{{ request('from') }}">
                </div>

                <div class="form-group flex-1 min-w-150">
                    <label class="form-label">To</label>
                    <input type="date" name="to" class="form-input" value="{{ request('to') }}">
                </div>

                <div class="form-group flex gap-2">
                    <button type="submit" class="btn btn-primary">
                    Filter
                    </button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Expenses List -->
        <div class="card-full">
            @if($expenses->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-border">
                                <th class="text-left py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Date</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Category</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Description</th>
                                <th class="text-right py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Amount</th>
                                <th class="text-center py-3 px-3 text-xs font-semibold uppercase tracking-wider text-text-muted">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expenses as $expense)
                                <tr class="border-b border-border hover:bg-bg-elevated transition-colors">
                                    <td class="py-3 px-3 text-sm">
                                        {{ $expense->expense_date->format('M d, Y') }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-flex items-center gap-1">
                                            <span style="font-size: 1.25rem;">{{ $expense->category->icon }}</span>
                                            <span>{{ $expense->category->name }}</span>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-sm">
                                        {{ $expense->description }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-semibold" style="color: var(--accent);">
                                        ₹{{ number_format($expense->amount, 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <div class="flex justify-center gap-2 text-sm">
                                            <a href="{{ route('expenses.edit', $expense) }}" 
                                               class="text-accent hover:text-accent-hover transition-colors">
                                                ✏️ Edit
                                            </a>
                                            <span style="color: var(--text-muted); opacity: 0.3;">|</span>
                                            <form method="POST" action="{{ route('expenses.destroy', $expense) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this expense?')" 
                                                  class="inline">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="text-danger hover:text-danger-hover transition-colors">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $expenses->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p class="empty-state-title">No expenses found</p>
                    <p class="empty-state-text">Start tracking your expenses today!</p>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                        Add Your First Expense
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>