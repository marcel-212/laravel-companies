
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $project->name }}</h1>

        <div>
            <a href="{{ route('projects.edit', $project) }}"
               class="btn btn-warning">Edytuj</a>

            <a href="{{ route('projects.index') }}"
               class="btn btn-secondary">Powrót</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Informacje o projekcie</h5>

            <p><strong>Firma:</strong>
                {{ $project->company->name }}
            </p>

            <p><strong>Opis:</strong>
                {{ $project->description ?? '-' }}
            </p>

            <p><strong>Typ:</strong> {{ $project->type }}</p>
            <p><strong>Status:</strong> {{ [
    'planned' => 'Zaplanowany',
    'in_progress' => 'W trakcie',
    'completed' => 'Zakończony',
    'cancelled' => 'Anulowany',
][$project->status] ?? $project->status }}</p>
            <p><strong>Priorytet:</strong> {{ [
    'low' => 'Niski',
    'medium' => 'Średni',
    'high' => 'Wysoki',
][$project->priority] ?? $project->priority }}</p>

            <p><strong>Oczekiwany przychód:</strong>
                {{ number_format($project->expected_revenue, 2, ',', ' ') }} zł
            </p>

            <p><strong>Budżet:</strong>
                {{ $project->budget !== null
                    ? number_format($project->budget, 2, ',', ' ') . ' zł'
                    : '-' }}
            </p>

            <p><strong>Data rozpoczęcia:</strong>
                {{ $project->start_date?->format('d.m.Y') ?? '-' }}
            </p>

            <p><strong>Termin zakończenia:</strong>
                {{ $project->due_date?->format('d.m.Y') ?? '-' }}
            </p>

            <p><strong>Utworzono:</strong>
                {{ $project->created_at->format('d.m.Y H:i') }}
            </p>
        </div>
    </div>
</div>
@endsection
