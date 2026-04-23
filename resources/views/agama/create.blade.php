@include('layout.header')

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5>Tambah Agama</h5>
    </div>

    <div class="card-body">

        <a href="{{ route('agama.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <form action="{{ route('agama.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Agama</label>
                <input type="text" name="nama_agama" class="form-control" placeholder="Masukkan agama" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
        </form>

    </div>
</div>

@include('layout.footer')