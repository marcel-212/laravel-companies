
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Projekty</h1>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            Dodaj projekt
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Firma</th>
                <th>Typ</th>
                <th>Status</th>
                <th>Priorytet</th>
                <th>Przychód</th>
                <th>Budżet</th>
                <th>Termin</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
                <tr>
                    <td>
                        <a href="{{ route('projects.show', $project) }}">
                            {{ $project->name }}
                        </a>
                    </td>
                    <td>{{ $project->company->name }}</td>
                    <td>{{ $project->type }}</td>
                    <td>{{ [
                            'planned' => 'Zaplanowany',
                            'in_progress' => 'W trakcie',
                            'completed' => 'Zakończony',
                            'cancelled' => 'Anulowany',
                        ][$project->status] ?? $project->status }}
                    </td>
                    <td>{{ [
                        'low' => 'Niski',
                        'medium' => 'Średni',
                        'high' => 'Wysoki',
                    ][$project->priority] ?? $project->priority }}</td>
                    <td>{{ number_format($project->expected_revenue, 2, ',', ' ') }} zł</td>
                    <td>
                        {{ $project->budget !== null
                            ? number_format($project->budget, 2, ',', ' ') . ' zł'
                            : '-' }}
                    </td>
                    <td>
                        {{ $project->due_date
                            ? $project->due_date->format('d.m.Y')
                            : '-' }}
                    </td>
                    <td>
                        <a href="{{ route('projects.edit', $project) }}"
                           class="btn btn-sm btn-warning">
                            Edytuj
                        </a>

                        <form action="{{ route('projects.destroy', $project) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Czy na pewno chcesz usunąć ten projekt?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Usuń
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        Brak projektów do wyświetlenia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
