@include('layout.header')

<div class="card">
    <div class="card-header bg-primary text-white">Tambah Pekerjaan</div>

    <div class="card-body">
        <form action="{{ route('pekerjaan.store') }}" method="POST">
            @csrf
            <input type="text" name="nama_pekerjaan" class="form-control mb-3" placeholder="Nama pekerjaan">
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

@include('layout.footer')