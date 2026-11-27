
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Edytuj firmę</h1>

    <form action="{{ route('companies.update', $company) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nazwa firmy</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $company->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control"
                   value="{{ old('email', $company->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Telefon</label>
            <input type="text" name="phone"
                   class="form-control"
                   value="{{ old('phone', $company->phone) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Adres</label>
            <input type="text" name="address"
                   class="form-control"
                   value="{{ old('address', $company->address) }}">
        </div>

        <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Anuluj</a>
    </form>
</div>
@endsection
