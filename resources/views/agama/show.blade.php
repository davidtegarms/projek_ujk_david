@include('layout.header')

<div class="card">
    <div class="card-header bg-info text-white">
        <h5>Detail Agama</h5>
    </div>

    <div class="card-body">

        <a href="{{ route('agama.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <table class="table table-bordered">
            <tr>
                <th width="200px">Agama</th>
                <td>{{ $agama->nama_agama }}</td>
            </tr>
        </table>

    </div>
</div>

@include('layout.footer')