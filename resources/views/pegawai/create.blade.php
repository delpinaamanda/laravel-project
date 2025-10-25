@extends('layouts.user_type.auth')

@section('content')
<div class="container mt-4">
    <h4>Tambah Pegawai Baru</h4>

    <form action="{{ route('pegawai.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Pegawai</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Unit Kerja</label>
            <input type="text" name="unit" class="form-control" required>
        </div>

        <button class="btn btn-success" type="submit">Simpan</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
