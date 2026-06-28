<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">✏️ Edit Expense</h2>
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">← Back</a>
        </div>
    </x-slot>

    <div class="page-content">
        <div class="card">
            
            <form method="POST" action="{{ route('expenses.update', $expense) }}">
                @csrf
                @method('PUT')

                <!-- Category Selection -->
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-2">
                        @foreach($categories as $category)
                            <label class="category-option">
                                <input type="radio" 
                                       name="category_id" 
                                       value="{{ $category->id }}"
                                       {{ old('category_id', $expense->category_id) == $category->id ? 'checked' : '' }}>
                                <div class="category-box">
                                    <span class="category-name">{{ $category->name }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('category_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Amount -->
                <div class="form-group mt-4">
                    <label for="amount" class="form-label">Amount (₹) *</label>
                    <div class="relative">
                        <span style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);">₹</span>
                        <input type="number" 
                               name="amount" 
                               id="amount" 
                               class="form-input @error('amount') border-danger @enderror" 
                               style="padding-left: 1.75rem;"
                               step="0.01" 
                               min="0.01" 
                               value="{{ old('amount', $expense->amount) }}" 
                               placeholder="0.00">
                    </div>
                    @error('amount')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label">Description *</label>
                    <textarea name="description" 
                              id="description" 
                              class="form-input @error('description') border-danger @enderror" 
                              rows="3" 
                              placeholder="What did you spend on?">{{ old('description', $expense->description) }}</textarea>
                    @error('description')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div class="form-group">
                    <label for="expense_date" class="form-label">Date *</label>
                    <input type="date" 
                           name="expense_date" 
                           id="expense_date" 
                           class="form-input @error('expense_date') border-danger @enderror" 
                           value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" >
                    @error('expense_date')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex gap-3 mt-6 pt-4" style="border-top: 1px solid var(--border);">
                    <button type="submit" class="btn btn-primary flex-1">
                    Update Expense
                    </button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>