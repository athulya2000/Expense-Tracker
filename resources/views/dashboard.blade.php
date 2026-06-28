<x-app-layout>
    <x-slot name="header">
        <h2>📊 Dashboard</h2>
    </x-slot>

    <div class="page-content-full">
        <!-- Welcome Card -->
        <div class="dash-welcome">
            <div class="dash-welcome-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <h3>Welcome back, {{ Auth::user()->name }}!</h3>
                <p>Track your expenses and stay on budget.</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <div class="card-full" style="padding: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">This Month</div>
                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
                    ₹{{ number_format($totalThisMonth ?? 0, 2) }}
                </div>
            </div>
            <div class="card-full" style="padding: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">This Week</div>
                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
                    ₹{{ number_format($totalThisWeek ?? 0, 2) }}
                </div>
            </div>
            <div class="card-full" style="padding: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Avg Daily</div>
                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
                    ₹{{ number_format($averageDaily ?? 0, 2) }}
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <!-- Monthly Trend -->
            <div class="card-full">
                <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">📈 Monthly Trend</h3>
                <div style="display: flex; align-items: flex-end; height: 150px; gap: 0.5rem; padding-top: 0.5rem;">
                    @foreach($monthlyTrend ?? [] as $data)
                        @php
                            $maxValue = max(array_column($monthlyTrend, 'total')) ?: 1;
                            $height = ($data['total'] / $maxValue) * 100;
                        @endphp
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 100%; background: var(--accent-light); border-radius: 4px 4px 0 0; height: {{ $height }}%; min-height: 4px; position: relative; transition: height 0.3s ease;">
                                <div style="position: absolute; top: -1.25rem; left: 50%; transform: translateX(-50%); font-size: 0.7rem; color: var(--text-muted); font-weight: 600; white-space: nowrap;">
                                    ₹{{ number_format($data['total'], 0) }}
                                </div>
                            </div>
                            <div style="font-size: 0.65rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500;">
                                {{ $data['month'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Categories -->
            <div class="card-full">
                <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">🏷️ Top Categories</h3>
                @if(isset($topCategories) && $topCategories->count() > 0)
                    <div style="space-y: 2;">
                        @foreach($topCategories as $category)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border);">
                                <span style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="font-size: 1.25rem;">{{ $category->category->icon }}</span>
                                    <span style="font-weight: 500;">{{ $category->category->name }}</span>
                                </span>
                                <span style="font-weight: 600; color: var(--accent);">₹{{ number_format($category->total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: var(--text-secondary); text-align: center; padding: 1rem 0;">No expenses this month</p>
                @endif
            </div>
        </div>

        <!-- Recent Expenses -->
        <div class="card-full">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1rem; font-weight: 600;">🕐 Recent Expenses</h3>
                <a href="{{ route('expenses.index') }}" class="link">View all →</a>
            </div>
            @if(isset($recentExpenses) && $recentExpenses->count() > 0)
                <div style="space-y: 2;">
                    @foreach($recentExpenses as $expense)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border);">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <span style="font-size: 1.25rem;">{{ $expense->category->icon }}</span>
                                <div>
                                    <div style="font-weight: 500;">{{ $expense->description }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $expense->expense_date->format('M d, Y') }}</div>
                                </div>
                            </div>
                            <span style="font-weight: 600; color: var(--accent);">₹{{ number_format($expense->amount, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-secondary); text-align: center; padding: 1rem 0;">No recent expenses</p>
            @endif
        </div>
    </div>
</x-app-layout>