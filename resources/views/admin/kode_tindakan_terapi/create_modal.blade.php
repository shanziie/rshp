{{-- Modal Tambah Kode Tindakan/Terapi --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.kode_tindakan_terapi.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kode Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode (Max 5 Karakter)</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: T01" maxlength="5" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="idkategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->idkategori }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jenis Tindakan</label>
                        <select name="idkategori_klinis" class="form-control" required>
                            <option value="">-- Pilih Jenis Tindakan --</option>
                            @foreach($kategoriKlinisList as $kk)
                                <option value="{{ $kk->idkategori_klinis }}">{{ $kk->nama_kategori_klinis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Tindakan/Terapi</label>
                        <textarea name="deskripsi_tindakan_terapi" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Simpan Kode</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>