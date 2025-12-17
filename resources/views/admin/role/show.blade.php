@extends('layouts.lte.main')

@section('title', 'Detail Role')

@section('content')
<div class="container-fluid">
    <h1>Detail Role</h1>

    <ul class="list-group">
        <li class="list-group-item">
            <strong>ID:</strong> {{ $item->idrole }}
        </li>
        <li class="list-group-item">
            <strong>Nama Role:</strong> {{ $item->nama_role }}
        </li>
    </ul>

    <a href="{{ route('admin.role.index') }}" class="btn btn-secondary mt-3">
        Kembali
    </a>
</div>
@endsection
