@include('layout.header')

<div class="card">
    <div class="card-header bg-warning">Edit Pekerjaan</div>

    <div class="card-body">
        <form action="{{ route('pekerjaan.update', $pekerjaan->id) }}" method="POST">
            @csrf @method('PUT')
            <input type="text" name="nama_pekerjaan" value="{{ $pekerjaan->nama_pekerjaan }}" class="form-control mb-3">
            <button class="btn btn-warning">Update</button>
        </form>
    </div>
</div>

@include('layout.footer')