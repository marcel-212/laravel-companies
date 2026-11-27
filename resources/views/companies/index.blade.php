@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Firmy</h1>
        <a href="{{ route('companies.create') }}" class="btn btn-primary">
            Dodaj firmę
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Adres</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($companies as $company)
                <tr>
                    <td>
                        <a href="{{ route('companies.show', $company) }}">
                            {{ $company->name }}
                        </a>
                    </td>
                    <td>{{ $company->email }}</td>
                    <td>{{ $company->phone }}</td>
                    <td>{{ $company->address }}</td>
                    <td>
                        <a href="{{ route('companies.edit', $company) }}"
                        class="btn btn-sm btn-warning">
                            Edytuj
                        </a>

                        <form action="{{ route('companies.destroy', $company) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Czy na pewno chcesz usunąć tę firmę?')">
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
                    <td colspan="4" class="text-center">
                        Brak firm do wyświetlenia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection