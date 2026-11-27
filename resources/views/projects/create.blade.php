
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Dodaj projekt</h1>

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Firma</label>
            <select name="company_id"
                    class="form-select @error('company_id') is-invalid @enderror"
                    required>
                <option value="">Wybierz firmę</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}"
                        {{ old('company_id', $selectedCompany) == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
            @error('company_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nazwa projektu</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Opis</label>
            <textarea name="description" class="form-control"
                      rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Typ projektu</label>
            <input type="text" name="type"
                   class="form-control @error('type') is-invalid @enderror"
                   value="{{ old('type') }}" required>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="planned" {{ old('status', 'planned') == 'planned' ? 'selected' : '' }}>Zaplanowany</option>
                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>W trakcie</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Zakończony</option>
                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Anulowany</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Priorytet</label>
            <select name="priority" class="form-select" required>
                <option value="low" {{ old('priority', 'medium') == 'low' ? 'selected' : '' }}>Niski</option>
                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Średni</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Wysoki</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Oczekiwany przychód (zł)</label>
            <input type="number" step="0.01" min="0"
                   name="expected_revenue" class="form-control"
                   value="{{ old('expected_revenue', 0) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Budżet (zł)</label>
            <input type="number" step="0.01" min="0"
                   name="budget" class="form-control"
                   value="{{ old('budget') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Data rozpoczęcia</label>
            <input type="date" name="start_date" class="form-control"
                   value="{{ old('start_date') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Termin zakończenia</label>
            <input type="date" name="due_date" class="form-control"
                   value="{{ old('due_date') }}">
        </div>

        <button type="submit" class="btn btn-primary">Zapisz projekt</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Anuluj</a>
    </form>
</div>
@endsection
