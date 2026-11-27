
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $company->name }}</h1>

        <div>
            <a href="{{ route('companies.edit', $company) }}"
               class="btn btn-warning">Edytuj firmę</a>

            <a href="{{ route('companies.index') }}"
               class="btn btn-secondary">Powrót</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Informacje o firmie</h5>

            <p><strong>Email:</strong> {{ $company->email ?? '-' }}</p>
            <p><strong>Telefon:</strong> {{ $company->phone ?? '-' }}</p>
            <p><strong>Adres:</strong> {{ $company->address ?? '-' }}</p>
            <p><strong>Data dodania:</strong>
                {{ $company->created_at->format('d.m.Y H:i') }}
            </p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Projekty firmy</h2>

        <a href="{{ route('projects.create', ['company_id' => $company->id]) }}"
           class="btn btn-primary">
            Dodaj nowy projekt
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Typ</th>
                <th>Status</th>
                <th>Priorytet</th>
                <th>Oczekiwany przychód</th>
                <th>Termin</th>
            </tr>
        </thead>

        <tbody>
            @forelse($company->projects as $project)
                <tr>
                    <td>
                        <a href="{{ route('projects.show', $project) }}">
                            {{ $project->name }}
                        </a>
                    </td>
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
                    <td>
                        {{ number_format($project->expected_revenue, 2, ',', ' ') }} zł
                    </td>
                    <td>
                        {{ $project->due_date?->format('d.m.Y') ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Ta firma nie ma jeszcze żadnych projektów.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
