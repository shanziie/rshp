@extends('layouts.lte.main')

@section('title', 'Dashboard Admin')

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    
    {{-- STATISTIC BOXES (SMALL BOX) --}}
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            {{-- Panggil variable $userCount dari Controller --}}
            <h3>{{ $userCount }}</h3>
            <p>Total User</p>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
          <a href="{{ route('admin.user.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $pemilikCount }}</h3>
            <p>Pemilik Terdaftar</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-tag"></i>
          </div>
          <a href="{{ route('admin.pemilik.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $petCount }}</h3>
            <p>Pasien Hewan</p>
          </div>
          <div class="icon">
            <i class="fas fa-paw"></i>
          </div>
          <a href="{{ route('admin.pet.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{ $roleCount }}</h3>
            <p>Role Akses</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-shield"></i>
          </div>
          <a href="{{ route('admin.role.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>

    {{-- TABEL USER TERBARU --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Pengguna Terbaru</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table m-0">
                            <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Bergabung</th>
                            </tr>
                            </thead>
                            <tbody>
                            {{-- Panggil variable $latestUsers dari Controller --}}
                            @forelse($latestUsers as $user)
                            <tr>
                                <td>{{ $user->nama }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="badge badge-info">{{ $role->nama_role }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    {{ $user->created_at ? $user->created_at->diffForHumans() : '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data user.</td>
                            </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <a href="{{ route('admin.user.create') }}" class="btn btn-sm btn-info float-left">Tambah User Baru</a>
                    <a href="{{ route('admin.user.index') }}" class="btn btn-sm btn-secondary float-right">Lihat Semua User</a>
                </div>
            </div>
        </div>
    </div>

  </div>
</section>
@endsection