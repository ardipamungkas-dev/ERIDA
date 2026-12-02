<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-RIDA</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/erida.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            /* Latar belakang abu-abu sangat muda */
            background-color: #f0f2f5; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            max-width: 450px;
            width: 100%;
            background: white;
            /* Sudut membulat yang lebih besar */
            border-radius: 20px; 
            padding: 0; 
            /* Bayangan lembut untuk efek mengambang */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); 
            overflow: hidden; /* Penting agar header melengkung sempurna */
        }
        .card-header-aesthetic {
            /* Gradient hijau muda ke hijau tua */
            background: linear-gradient(135deg, #7B1F34, #000000 ); 
            color: white;
            padding: 30px 25px 20px 25px;
            /* Sudut bawah melengkung */
            border-bottom-left-radius: 50% 15%; 
            border-bottom-right-radius: 50% 15%;
            margin-bottom: 20px;
        }
        .header-title {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .header-subtitle {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        .card-body {
            padding: 20px 30px 40px 30px;
        }
        .form-control {
            border-radius: 8px; /* Input lebih membulat */
            padding: 10px;
        }
        .btn-login {
            background: linear-gradient(135deg, #7B1F34, #000000 ); 
            border: none;
            border-radius: 8px;
            padding: 10px 0;
            transition: background-color 0.3s ease;
        }
        .btn-login:hover {
            background-color: #548b48;
        }
        .text-footer {
            margin-top: 20px;
            color: #6c757d;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="card-header-aesthetic text-center">
       
        <div class="header-title">LOGIN E-RIDA</div>
        <div class="header-subtitle">KOTA SUKABUMI</div>
        <div class="header-subtitle mt-2">Aplikasi Elektronik Riset dan Inovasi Daerah</div>
    </div>
    
    <div class="card-body">
        <form method="POST" action="{{ route('login') }}"> 
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label small text-muted">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email Anda">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small text-muted">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required placeholder="Masukkan password Anda">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small" for="remember">Ingat Saya</label>
                </div>
                @if (Route::has('password.request'))
                    <a class="small text-muted" href="{{ route('password.request') }}">Lupa Password?</a>
                @endif
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-login btn-lg text-white">
                    MASUK
                </button>
            </div>
        </form>
        
        <div class="text-center text-footer">
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>