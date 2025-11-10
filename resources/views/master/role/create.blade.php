@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
<div class="container">
    <h1>Tambah Role</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.role.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_role" class="form-label">Nama Role</label>
            <input type="text"
                   name="nama_role"
                   id="nama_role"
                   class="form-control @error('nama_role') is-invalid @enderror"
                   value="{{ old('nama_role') }}">
            @error('nama_role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
