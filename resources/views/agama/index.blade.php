@include('layout.header')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Data Agama</h5>
        <a href="{{ route('agama.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="card-body">

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="50px">No</th>
                    <th>Agama</th>
                    <th width="200px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allAgama as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->nama_agama }}</td>
                    <td>
                        <a href="{{ route('agama.show', $r->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('agama.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('agama.destroy', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@include('layout.footer')