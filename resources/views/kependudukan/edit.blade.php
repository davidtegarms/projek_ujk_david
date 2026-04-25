@include('layout.header')

<div class="card">
    <div class="card-header bg-warning">
        <h5>Edit Kependudukan</h5>
    </div>

    <div class="card-body">

        <a href="{{ route('kependudukan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <form action="{{ route('kependudukan.update', $Kependudukan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" value="{{ $Kependudukan->nik }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $Kependudukan->nama }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" required>{{ $Kependudukan->alamat }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" {{ $Kependudukan->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $Kependudukan->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ $Kependudukan->tempat_lahir }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ $Kependudukan->tanggal_lahir }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Agama</label>
                    <select name="agama_id" class="form-select" required>
                        <option value="">Pilih Agama</option>
                        @foreach($agama as $item)
                            <option value="{{ $item->id }}" {{ $Kependudukan->agama_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_agama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Pekerjaan</label>
                    <select name="pekerjaan_id" class="form-select" required>
                        <option value="">Pilih</option>
                        @foreach($pekerjaan as $item)
                            <option value="{{ $item->id }}"
                                {{ $Kependudukan->pekerjaan_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_pekerjaan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Pendidikan</label>
                    <input type="text" name="pendidikan" class="form-control" value="{{ $Kependudukan->pendidikan }}" required>
                </div>

            </div>

            <button class="btn btn-warning">Update</button>
        </form>

    </div>
</div>

@include('layout.footer')