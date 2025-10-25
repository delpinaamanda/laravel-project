@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
  <!-- Card Sambutan -->
  <div class="row">
    <div class="col-lg-12 mb-4">
      <div class="card bg-gradient-info text-white shadow-sm border-0">
        <div class="card-body py-4">
          <h1 class="welcome-title mb-2">
            Selamat Datang, {{ Auth::user()->name ?? 'User' }} 👋
          </h1>
          <p class="welcome-subtitle mb-0">
            Sistem Dashboard <strong>Dinas PUPR Parepare</strong>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- 3 Card Informasi -->
  <div class="row">
    <!-- Ringkasan -->
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center d-flex flex-column justify-content-center">
          <div class="icon mb-3 text-primary">
            <i class="ni ni-chart-bar-32 fa-2x"></i>
          </div>
          <h5 class="card-title">Ringkasan</h5>
          <p class="card-text text-sm text-muted">
            Pantauan data seperti rekap absensi dan laporan pegawai.
          </p>
        </div>
      </div>
    </div>

    <!-- Jumlah Pegawai -->
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center d-flex flex-column justify-content-center">
          <div class="icon mb-3 text-success">
            <i class="ni ni-single-02 fa-2x"></i>
          </div>
          <h5 class="card-title">Jumlah Pegawai</h5>
          <h2 class="card-number font-weight-bold text-dark">
            {{ $jumlahPegawai ?? 0 }}
          </h2>
        </div>
      </div>
    </div>

    <!-- Rekap Kehadiran -->
    <div class="col-lg-4 col-md-12 mb-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center d-flex flex-column justify-content-center">
          <div class="icon mb-3 text-warning">
            <i class="ni ni-calendar-grid-58 fa-2x"></i>
          </div>
          <h5 class="card-title">Rekap Kehadiran</h5>
          <p class="card-text text-sm text-muted">
            Lihat laporan kehadiran pegawai secara <em>real-time</em> dan akurat.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
