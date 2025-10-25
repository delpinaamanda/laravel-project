@extends('layouts.user_type.guest')

@section('content')

<main class="main-content mt-0">
  <section>
    <div class="page-header min-vh-100 d-flex align-items-center">
      <div class="container">
        <div class="row justify-content-center">
          <div class="card-body text-center">

          </div>
          <!-- Bagian Form -->
          <div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
            <div class="card shadow-lg border-0 rounded-4">
              <div class="card-header bg-white text-center pb-0 pt-3">
                 <!-- 🔹 Tambahkan logo di sini -->
          <img src="{{ asset('assets/img/dpupr.jpg') }}" 
            alt="Logo" 
            class="mb-3" 
            style="width: 100px; height: auto;">

                <h3 class="Poppins-bold" style="color: #4659ba;">Dinas PUPR Parepare</h3>
                <p class="text-muted mb-0">Sistem Informasi</p>
              </div>
              <div class="card-body px-4 py-3">
                <form role="form" method="POST" action="/session">
                  @csrf
                  <!-- Email -->
                  <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input 
                      type="email" 
                      class="form-control border rounded-3" 
                      name="email" 
                      id="email" 
                      placeholder="Masukkan email Anda" 
                      value="{{ old('email', 'admin@softui.com') }}" 
                      aria-label="Email">
                    @error('email')
                      <p class="text-danger text-xs mt-2">{{ $message }}</p>
                    @enderror
                  </div>

                  <!-- Password -->
                  <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input 
                      type="password" 
                      class="form-control border rounded-3" 
                      name="password" 
                      id="password" 
                      placeholder="Masukkan password" 
                      value="secret" 
                      aria-label="Password">
                    @error('password')
                      <p class="text-danger text-xs mt-2">{{ $message }}</p>
                    @enderror
                  </div>

                  {{-- <!-- Remember Me -->
                  <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="rememberMe" checked>
                    <label class="form-check-label" for="rememberMe">Ingat saya</label>
                  </div> --}}

                  <!-- Button -->
                  <div class="d-grid">
                    <button type="submit" 
                  class="btn btn-lg rounded-2 text-white" 
                  style="background-color: #0b3d91; border: none;">
                  Login
                </button>
              </div>


              <!-- Footer -->
              <div class="card-footer text-center bg-white border-0 pt-3">
                {{-- <small class="text-muted">
                  Lupa password? 
                  <a href="/login/forgot-password" class="text-primary fw-semibold">Reset di sini</a>
                </small>
                <p class="mt-3 mb-0 text-sm">
                  Belum punya akun?
                  <a href="register" class="text-primary fw-semibold">Daftar sekarang</a>
                </p>
              </div> --}}
            </div>
          </div>

          {{-- <!-- Bagian Gambar / Background -->
          <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center">
            <img src="{{ asset('assets/img/logo.jpg') }}" 
                 alt="Illustration" 
                 class="img-fluid rounded-4 shadow-lg" 
                 style="max-height: 500px; object-fit: cover;"> --}}
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

@endsection
