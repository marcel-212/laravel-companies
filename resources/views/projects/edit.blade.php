
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Edytuj projekt</h1>

    <form action="{{ route('projects.update', $project) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Firma</label>
            <input type="text" class="form-control"
                   value="{{ $project->company->name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Nazwa projektu</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $project->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Opis</label>
            <textarea name="description" class="form-control"
                      rows="3">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Typ projektu</label>
            <input type="text" name="type" class="form-control"
                   value="{{ old('type', $project->type) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="planned" {{ old('status', $project->status) == 'planned' ? 'selected' : '' }}>Zaplanowany</option>
                <option value="in_progress" {{ old('status', $project->status) == 'in_progress' ? 'selected' : '' }}>W trakcie</option>
                <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>Zakończony</option>
                <option value="cancelled" {{ old('status', $project->status) == 'cancelled' ? 'selected' : '' }}>Anulowany</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Priorytet</label>
            <select name="priority" class="form-select" required>
                <option value="low" {{ old('priority', $project->priority) == 'low' ? 'selected' : '' }}>Niski</option>
                <option value="medium" {{ old('priority', $project->priority) == 'medium' ? 'selected' : '' }}>Średni</option>
                <option value="high" {{ old('priority', $project->priority) == 'high' ? 'selected' : '' }}>Wysoki</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Oczekiwany przychód (zł)</label>
            <input type="number" step="0.01" min="0"
                   name="expected_revenue" class="form-control"
                   value="{{ old('expected_revenue', $project->expected_revenue) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Budżet (zł)</label>
            <input type="number" step="0.01" min="0"
                   name="budget" class="form-control"
                   value="{{ old('budget', $project->budget) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Data rozpoczęcia</label>
            <input type="date" name="start_date" class="form-control"
                   value="{{ old('start_date', $project->start_date) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Termin zakończenia</label>
            <input type="date" name="due_date" class="form-control"
                   value="{{ old('due_date', $project->due_date) }}">
        </div>

        <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Anuluj</a>
    </form>
</div>
@endsection
