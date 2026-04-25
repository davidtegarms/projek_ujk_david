@include('layout.header')

<div class="card">
    <div class="card-header bg-info text-white">Detail</div>

    <div class="card-body">
        <p>{{ $pekerjaan->nama_pekerjaan }}</p>
    </div>
</div>

@include('layout.footer')