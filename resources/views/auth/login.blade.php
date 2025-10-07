@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<style>
  /* === Background biru langit === */
  body {
      background: linear-gradient(180deg, #4fc3f7, #81d4fa);
      overflow: hidden;
      position: relative;
      font-family: 'Poppins', sans-serif;
  }

  canvas#quantumBg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
  }

  /* === Container putih dengan shadow === */
  .login-container {
      position: relative;
      z-index: 2;
      background: #fff;
      border-radius: 24px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.25);
      padding: 2rem 2.5rem;
      transition: transform 0.3s ease;
  }

  .login-container:hover {
      transform: scale(1.02);
  }

  .login-title {
      color: #000;
      font-weight: 600;
      font-size: 1.8rem;
      text-align: center;
      margin-bottom: 1.8rem;
  }

  /* === Input Form Ofal === */
  .form-input {
      background: #fff;
      border: 1px solid #ccc;
      color: #000;
      border-radius: 9999px; /* ofal */
      padding: 12px 18px;
      width: 100%;
      font-size: 0.95rem;
      transition: all 0.3s ease;
  }

  .form-input:focus {
      outline: none;
      border-color: #4fc3f7;
      box-shadow: 0 0 10px rgba(79, 195, 247, 0.5);
  }

  label {
      color: #000;
      font-size: 0.9rem;
      font-weight: 500;
      margin-left: 8px;
  }

  /* === Tombol Ofal === */
  button {
      width: 100%;
      background: #4fc3f7;
      color: #fff;
      font-weight: 600;
      padding: 12px;
      border: none;
      border-radius: 9999px; /* ofal */
      cursor: pointer;
      font-size: 1rem;
      transition: all 0.3s ease;
  }

  button:hover {
      background: #03a9f4;
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(3, 169, 244, 0.6);
  }

  a {
      color: #000;
      text-decoration: underline;
  }

  .text-gray {
      color: #333;
  }

  /* === Footer versi === */
  .version-text {
      position: absolute;
      bottom: 10px;
      width: 100%;
      text-align: center;
      color: #000;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      z-index: 2;
  }

  .version-text span {
      color: #4fc3f7;
      font-weight: 600;
  }
</style>

<canvas id="quantumBg"></canvas>

<div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
  <div class="w-full max-w-md login-container">
    
    {{-- Logo --}}
    <div class="flex justify-center mb-6">
      <img src="{{ asset('images/logo SM.svg') }}" alt="Logo SM" class="h-16 w-auto">
    </div>

    {{-- Title --}}
    <h1 class="login-title">Selamat Datang Kembali</h1>

    {{-- Status / Flash --}}
    @if (session('status'))
      <div class="mb-4 text-green-600 text-sm text-center">
        {{ session('status') }}
      </div>
    @endif

    {{-- Form Login --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
      @csrf

      <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input">
        @error('email') 
          <p class="text-red-600 text-xs mt-1">{{ $message }}</p> 
        @enderror
      </div>

      <div>
        <label>Password</label>
        <input type="password" name="password" required class="form-input">
        @error('password') 
          <p class="text-red-600 text-xs mt-1">{{ $message }}</p> 
        @enderror
      </div>

      <div class="flex items-center justify-between text-sm text-gray">
        <label class="flex items-center">
          <input type="checkbox" name="remember" class="mr-2 rounded-full">
          Ingat saya
        </label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}">Lupa Password?</a>
        @endif
      </div>

      <button type="submit">Masuk</button>
    </form>

    <p class="text-center text-sm text-gray mt-6">
      Belum punya akun?
      <a href="{{ route('register') }}" class="font-medium">Daftar Sekarang</a>
    </p>
  </div>
</div>

{{-- Footer Versi --}}
<div class="version-text">
  Version 1.0 — Powered by <span>Sidomulyo Dev</span> © 2025
</div>

{{-- === Background Quantum Script (Yellow Neon) === --}}
<script>
  const canvas = document.getElementById('quantumBg');
  const ctx = canvas.getContext('2d');
  canvas.width = innerWidth;
  canvas.height = innerHeight;

  class Particle {
      constructor(x, y, size, speedX, speedY, color) {
          this.x = x;
          this.y = y;
          this.size = size;
          this.speedX = speedX;
          this.speedY = speedY;
          this.color = color;
      }
      update() {
          this.x += this.speedX;
          this.y += this.speedY;
          if (this.x < 0 || this.x > canvas.width) this.speedX *= -1;
          if (this.y < 0 || this.y > canvas.height) this.speedY *= -1;
      }
      draw() {
          ctx.beginPath();
          ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
          ctx.fillStyle = this.color;
          ctx.shadowBlur = 20;
          ctx.shadowColor = this.color;
          ctx.fill();
      }
  }

  let particles = [];
  const colors = ['#fff176', '#ffee58', '#fff59d', '#fdd835']; // kuning neon
  function init() {
      particles = [];
      for (let i = 0; i < 70; i++) {
          const x = Math.random() * canvas.width;
          const y = Math.random() * canvas.height;
          const size = Math.random() * 2 + 1;
          const speedX = (Math.random() - 0.5) * 1.2;
          const speedY = (Math.random() - 0.5) * 1.2;
          const color = colors[Math.floor(Math.random() * colors.length)];
          particles.push(new Particle(x, y, size, speedX, speedY, color));
      }
  }

  function connect() {
      for (let a = 0; a < particles.length; a++) {
          for (let b = a; b < particles.length; b++) {
              let dx = particles[a].x - particles[b].x;
              let dy = particles[a].y - particles[b].y;
              let dist = Math.sqrt(dx * dx + dy * dy);
              if (dist < 120) {
                  ctx.strokeStyle = 'rgba(255,255,0,' + (1 - dist / 120) + ')';
                  ctx.lineWidth = 0.4;
                  ctx.beginPath();
                  ctx.moveTo(particles[a].x, particles[a].y);
                  ctx.lineTo(particles[b].x, particles[b].y);
                  ctx.stroke();
              }
          }
      }
  }

  function animate() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach(p => { p.update(); p.draw(); });
      connect();
      requestAnimationFrame(animate);
  }

  init();
  animate();

  window.addEventListener('resize', () => {
      canvas.width = innerWidth;
      canvas.height = innerHeight;
      init();
  });
</script>
@endsection
