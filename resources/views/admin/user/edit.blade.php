@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Edit User: <strong>{{ $user->nama }}</strong>
                </div>
                <div class="card-body">
                    {{-- Perhatikan route update menggunakan IDUSER --}}
                    <form action="{{ route('admin.user.update', $user->iduser) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password (Opsional) --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Roles (Checkbox dengan Auto-Checked) --}}
                        <div class="mb-3">
                            <label class="form-label d-block">Role / Jabatan</label>
                            @foreach($roles as $role)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" 
                                           name="roles[]" 
                                           id="role_{{ $role->idrole }}" 
                                           value="{{ $role->idrole }}"
                                           {{-- Logic untuk mencentang otomatis role yang sudah dimiliki user --}}
                                           {{ in_array($role->idrole, $userRoles) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_{{ $role->idrole }}">
                                        {{ $role->nama_role }}
                                    </label>
                                </div>
                            @endforeach
                            @error('roles')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Update User</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection