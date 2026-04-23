@include('layout.header')

<div class="card">
    <div class="card-header bg-info text-white">
        Detail Kependudukan
    </div>

    <div class="card-body">

        <a href="{{ route('kependudukan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <table class="table">
            <tr><th>NIK</th><td>{{ $Kependudukan->nik }}</td></tr>
            <tr><th>Nama</th><td>{{ $Kependudukan->nama }}</td></tr>
            <tr><th>Alamat</th><td>{{ $Kependudukan->alamat }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $Kependudukan->jenis_kelamin }}</td></tr>
            <tr><th>Tempat Lahir</th><td>{{ $Kependudukan->tempat_lahir }}</td></tr>
            <tr><th>Tanggal Lahir</th><td>{{ $Kependudukan->tanggal_lahir }}</td></tr>
            <tr><th>Agama</th><td>{{ $Kependudukan->agama->nama_agama }}</td></tr>
            <tr><th>Pendidikan</th><td>{{ $Kependudukan->pendidikan }}</td></tr>
        </table>

    </div>
</div>

@include('layout.footer')