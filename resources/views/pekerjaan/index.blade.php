@include('layout.header')

<div class="card">
    <div class="card-header bg-primary text-white">
        Data Pekerjaan
    </div>

    <div class="card-body">
        <a href="{{ route('pekerjaan.create') }}" class="btn btn-primary mb-3">+ Tambah</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pekerjaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allPekerjaan as $key => $p)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $p->nama_pekerjaan }}</td>
                    <td>
                        <!-- ✅ DETAIL -->
                        <a href="{{ route('pekerjaan.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('pekerjaan.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pekerjaan.destroy', $p->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('layout.footer')