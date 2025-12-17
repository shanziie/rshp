@if ($antrianAktif->count())
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Antrian Aktif Hari Ini</h3>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Hewan</th>
                    <th>Pemilik</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($antrianAktif as $item)
                <tr>
                    <td>{{ $item->no_urut }}</td>
                    <td>{{ $item->pet->nama ?? '-' }}</td>
                    <td>{{ $item->pet->pemilik->nama ?? '-' }}</td>
                    <td>
                        <span class="badge badge-warning">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>{{ $item->waktu_formatted }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="alert alert-info">
    Tidak ada antrian hari ini
</div>
@endif
