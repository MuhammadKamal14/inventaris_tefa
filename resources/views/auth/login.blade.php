<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Bagian header: menentukan judul halaman, karakter, dan stylesheet yang dipakai. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Inventaris TEFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
{{-- Halaman login utama: tempat semua elemen form ditampilkan. --}}
<div class="login-page">
    <div class="login-box">

        {{-- Bagian logo dan judul aplikasi. --}}

        <div class="login-logo">
            <div class="logo-mark">
                <i class="fas fa-flask"></i>  {{-- ikon flask seperti kisi-kisi --}}
            </div>
            <div class="login-logo-title">Inventaris TEFA</div>
            <div class="login-logo-sub">Sistem Manajemen Peminjaman Peralatan</div>
        </div>

        {{-- Tampilkan pesan error jika login gagal. --}}
        @if($errors->any())
        <div class="alert alert-error" style="margin-bottom:16px;">
            <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
        </div>
        @endif

        {{-- Tampilkan pesan sukses setelah login berhasil. --}}
        @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:16px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        {{-- Form login: mengirim data email dan password ke route login. --}}
        <form action="{{ route('login') }}" method="POST" class="login-form">
            {{-- @csrf adalah token keamanan Laravel agar form aman. --}}
            @csrf

            {{-- Input email pengguna. --}}
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="email@sekolah.ac.id"
                       required autofocus>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Input password pengguna. --}}
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       placeholder="••••••••"
                       required>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol untuk mengirim form login. --}}
            <button type="submit" class="btn btn-gold login-btn">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </form>
    </div>
</div>
</body>
</html>
