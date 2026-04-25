@include('layout.header')

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Kependudukan</h5>
        <a href="{{ route('kependudukan.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped table-sm">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>JK</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Agama</th>
                    <th>Pekerjaan</th>
                    <th>Pendidikan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allKependudukan as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->nik }}</td>
                    <td>{{ $r->nama }}</td>
                    <td>{{ $r->alamat }}</td>
                    <td>{{ $r->jenis_kelamin }}</td>
                    <td>{{ $r->tempat_lahir }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $r->agama->nama_agama ?? '-' }}</td>
                    <td>{{ $r->pekerjaan->nama_pekerjaan ?? '-' }}</td>
                    <td>{{ $r->pendidikan }}</td>
                    <td>
                        <a href="{{ route('kependudukan.show', $r->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('kependudukan.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('kependudukan.destroy', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@include('layout.footer')