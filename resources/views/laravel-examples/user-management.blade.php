{{-- @extends('layouts.user_type.auth')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Daftar Pegawai</h4>
    {{-- <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">+ Tambah Pegawai</a> --}}

    {{-- @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Email</th>
                <th>Unit Kerja</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pegawai as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->unit }}</td>
                    <td>
                        <!-- Tombol Show -->
                        <a href="{{ route('pegawai.show', $p->id) }}" class="btn btn-sm btn-info text-white">👁️</a>

                        <!-- Tombol Edit -->
                        <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-sm btn-warning">✏️</a>

                        <!-- Tombol Delete -->
                        <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pegawai ini?')">
                                🗑️
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data pegawai</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
 --}}



 --}}





@extends('layouts.user_type.auth')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Daftar Pegawai</h4>
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">+ Tambah Pegawai</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Unit Kerja</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pegawai as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->unit }}</td>
                    <td>
                        <!-- Tombol Show -->
                        <button 
                            class="btn btn-sm btn-info text-white"
                            data-bs-toggle="modal"
                            data-bs-target="#rekapModal{{ $p->id }}">
                            👁️
                        </button>

                        <!-- Tombol Edit -->
                        <a href="{{ route('pegawai.create', $p->id) }}" class="btn btn-sm btn-warning">
                            ✏️
                        </a>

                        <!-- Tombol Delete -->
                        <form 
                            action="{{ route('pegawai.destroy', $p->id) }}" 
                            method="POST" 
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                class="btn btn-sm btn-danger" 
                                onclick="return confirm('Hapus pegawai ini?')">
                                🗑️
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Rekapan Absensi -->
                <div 
                    class="modal fade" 
                    id="rekapModal{{ $p->id }}" 
                    tabindex="-1" 
                    aria-labelledby="rekapLabel{{ $p->id }}" 
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="rekapLabel{{ $p->id }}">
                                    Rekapan Absensi - {{ $p->name }}
                                </h5>
                                <button 
                                    type="button" 
                                    class="btn-close btn-close-white" 
                                    data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">
                                @php
                                    // Ambil data absensi pegawai dari relasi (jika sudah di-load di controller)
                                    $rekap = $p->absensi ?? [];
                                @endphp

                                @if(count($rekap) > 0)
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jam Masuk</th>
                                                <th>Jam Keluar</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($rekap as $r)
                                                <tr>
                                                    <td>{{ $r->tanggal }}</td>
                                                    <td>{{ $r->jam_masuk }}</td>
                                                    <td>{{ $r->jam_keluar }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $r->status == 'Hadir' ? 'success' : 'secondary' }}">
                                                            {{ $r->status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <p class="text-center text-muted mb-0">
                                        Belum ada data absensi untuk pegawai ini.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <tr>
                    <td colspan="5" class="text-muted text-center">
                        Belum ada data pegawai
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 
