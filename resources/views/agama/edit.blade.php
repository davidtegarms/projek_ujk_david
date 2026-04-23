@include('layout.header')

<div class="card">
    <div class="card-header bg-warning">
        <h5>Edit Agama</h5>
    </div>

    <div class="card-body">

        <a href="{{ route('agama.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <form action="{{ route('agama.update', $agama->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Agama</label>
                <input type="text" name="nama_agama" class="form-control" value="{{ $agama->nama_agama }}" required>
            </div>

            <button class="btn btn-warning">Update</button>
        </form>

    </div>
</div>

@include('layout.footer')