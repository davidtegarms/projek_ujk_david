@include('layout.header')

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5>Tambah Kependudukan</h5>
    </div>

    <div class="card-body">

        <a href="{{ route('kependudukan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <form action="{{ route('kependudukan.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" required></textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Agama</label>
                    <select name="agama_id" class="form-select" required>
                        <option value="">Pilih</option>
                        @foreach($agama as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_agama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Pekerjaan</label>
                    <select name="pekerjaan_id" class="form-select" required>
                        <option value="">Pilih</option>
                        @foreach($pekerjaan as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_pekerjaan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Pendidikan</label>
                    <input type="text" name="pendidikan" class="form-control" required>
                </div>

            </div>

            <button class="btn btn-primary">Simpan</button>
        </form>

    </div>
</div>

@include('layout.footer')