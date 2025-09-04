 @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Siswa</h2>

    <div class="card p-3">
        <p><strong>Nama:</strong> {{ $siswa->nama }}</p>
        <p><strong>NIS:</strong> {{ $siswa->nis }}</p>
        <p><strong>Gender:</strong> {{ $siswa->gender }}</p>
        <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>
        <p><strong>Kontak:</strong> {{ $siswa->kontak }}</p>
        <p><strong>Email:</strong> {{ $siswa->email }}</p>
        <p><strong>Status PKL:</strong> {{ $siswa->status_lapor_pkl }}</p>
        @if($siswa->foto)
            <p><strong>Foto:</strong></p>
            <img src="{{ asset('storage/'.$siswa->foto) }}" width="150">
        @endif
    </div>

    <a href="{{ route('siswa.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
