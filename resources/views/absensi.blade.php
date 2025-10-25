@extends('layouts.user_type.auth')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Riwayat Absensi</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <form action="{{ route('absensi.store') }}" method="POST" class="mb-4">
        @csrf
        {{-- <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label">Nama Pegawai</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Unit Kerja</label>
                <input type="text" name="unit_kerja" class="form-control" required>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Simpan Absensi</button>
            </div> --}}
        </div>
    </form>

    {{-- <h5>Riwayat Absensi Hari Ini</h5> --}}
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Unit Kerja</th>
                <th>Jam Masuk</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensi as $a)
                @php
                    // Asumsi jam kerja dimulai pukul 08:00
                    $jam_masuk = $a->jam_masuk ? \Carbon\Carbon::parse($a->jam_masuk) : null;
                    $jam_batas = \Carbon\Carbon::createFromTime(8, 0, 0);
                    $status = $jam_masuk && $jam_masuk->greaterThan($jam_batas) ? 'Lambat' : 'Tepat Waktu';
                @endphp
                <tr>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->unit_kerja }}</td>
                    <td>{{ $a->jam_masuk ?? '-' }}</td>
                    <td>{{ $a->created_at->format('d-m-Y') }}</td>
                    <td>
                        @if($status == 'Lambat')
                            <span class="badge bg-danger">Lambat</span>
                        @else
                            <span class="badge bg-success">Tepat Waktu</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
