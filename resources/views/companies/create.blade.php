@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Dodaj firmę</h1>

    <form action="{{ route('companies.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nazwa firmy</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control" value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Telefon</label>
            <input type="text" name="phone"
                   class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Adres</label>
            <input type="text" name="address"
                   class="form-control" value="{{ old('address') }}">
        </div>

        <button type="submit" class="btn btn-primary">Zapisz firmę</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Anuluj</a>
    </form>
</div>
@endsection