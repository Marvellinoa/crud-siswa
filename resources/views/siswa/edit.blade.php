 @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Data Siswa</h2>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $siswa->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NIS</label>
            <input type="text" name="nis" value="{{ $siswa->nis }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control">
                <option value="Laki-laki" {{ $siswa->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $siswa->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ $siswa->alamat }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kontak</label>
            <input type="text" name="kontak" value="{{ $siswa->kontak }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $siswa->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
            @if($siswa->foto)
                <img src="{{ asset('storage/'.$siswa->foto) }}" width="100" class="mt-2">
            @endif
        </div>

        <div class="mb-3">
            <label>Status PKL</label>
            <select name="status_lapor_pkl" class="form-control">
                <option value="Belum" {{ $siswa->status_lapor_pkl == 'Belum' ? 'selected' : '' }}>Belum</option>
                <option value="Sudah" {{ $siswa->status_lapor_pkl == 'Sudah' ? 'selected' : '' }}>Sudah</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
