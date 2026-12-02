@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
   <div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

    {{-- Pesan Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Menampilkan Error Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =================================================================== --}}
    {{-- FORM UNTUK UPDATE DATA DIRI (Email, No Hp, Nama Lengkap) --}}
    {{-- =================================================================== --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Diri</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.home.update.profile') }}" method="POST">
                @csrf
                
                {{-- Field Email --}}
                <div class="form-group">
                    <label for="email">Email *</label>
                    {{-- Tambahkan class is-invalid untuk menampilkan error langsung --}}
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

              
            
                {{-- Field Nama Lengkap --}}
                <div class="form-group">
                    <label for="name_input">Nama Lengkap *</label>
                    {{-- PERBAIKAN KRITIS: Ubah name="nama_lengkap" menjadi name="name" --}}
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name_input" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-icon-split">
                    <span class="text">SIMPAN DATA DIRI</span>
                </button>
            </form>
        </div>
    </div>

    {{-- =================================================================== --}}
    {{-- FORM UNTUK UPDATE PASSWORD --}}
    {{-- =================================================================== --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Password</h6>
            <small class="text-muted">Isi password jika ingin mengganti dengan password baru.</small>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.home.update.password') }}" method="POST">
                @csrf
                
                {{-- Field Password Baru --}}
                <div class="form-group">
                    <label for="password">New password *</label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        <div class="input-group-append">
                            <span class="input-group-text toggle-password" data-target="#password">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Field Konfirmasi Password Baru --}}
                <div class="form-group">
                    <label for="password_confirmation">New confirm password *</label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required>
                        <div class="input-group-append">
                            <span class="input-group-text toggle-password" data-target="#password_confirmation">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>
                    {{-- Error untuk field password_confirmation otomatis menggunakan error dari field 'password' --}}
                </div>

                <button type="submit" class="btn btn-primary btn-icon-split">
                    <span class="text">SIMPAN PASSWORD</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Script sederhana untuk fungsi "show/hide password" (ikon mata)
    document.querySelectorAll('.toggle-password').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            var targetId = this.getAttribute('data-target');
            var passwordField = document.querySelector(targetId);
            var icon = this.querySelector('i');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    });
</script>
@endsection