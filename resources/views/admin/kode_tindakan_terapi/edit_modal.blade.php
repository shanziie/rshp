{{-- Modal Edit Kode Tindakan/Terapi --}}
<div class="modal fade" id="editModal{{ $item->idkode_tindakan_terapi }}">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.kode_tindakan_terapi.update', $item->idkode_tindakan_terapi) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kode: {{ $item->kode }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode (Max 5 Karakter)</label>
                        <input type="text" name="kode" class="form-control" value="{{ $item->kode }}" maxlength="5" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="idkategori" class="form-control" required>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->idkategori }}" {{ $item->idkategori == $k->idkategori ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jenis Tindakan</label>
                        <select name="idkategori_klinis" class="form-control" required>
                            @foreach($kategoriKlinisList as $kk)
                                <option value="{{ $kk->idkategori_klinis }}" {{ $item->idkategori_klinis == $kk->idkategori_klinis ? 'selected' : '' }}>
                                    {{ $kk->nama_kategori_klinis }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Tindakan/Terapi</label>
                        <textarea name="deskripsi_tindakan_terapi" class="form-control" rows="3" required>{{ $item->deskripsi_tindakan_terapi }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Update Data</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>