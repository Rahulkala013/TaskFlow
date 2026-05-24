@extends('layouts.auth')
@section('title', 'TaskFlow – Sign In')
@section('auth-content')
<div class="w-full max-w-md animate-fade-in">
  <div class="mb-8">
    <h1 class="text-2xl font-bold text-text-primary mb-1" style="letter-spacing:-0.02em;">Welcome back</h1>
    <p class="text-sm text-text-secondary">Enter your credentials to access your dashboard.</p>
  </div>

  <div class="card-static p-7 rounded-2xl" style="background:rgba(18,24,38,0.6);backdrop-filter:blur(20px);">
    <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
      @csrf
      {{-- Email --}}
      <div>
        <label class="block text-xs font-medium text-text-secondary mb-1.5" for="email">Email Address</label>
        <div class="relative">
          <div class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </div>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="name@company.com"
                 class="input-field pl-10" autocomplete="email">
        </div>
        @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Password --}}
      <div x-data="{show:false}">
        <div class="flex items-center justify-between mb-1.5">
          <label class="text-xs font-medium text-text-secondary" for="password">Password</label>
          <a href="{{ route('forgot-password') }}" class="text-xs font-medium" style="color:#7C9DFF;">Forgot password?</a>
        </div>
        <div class="relative">
          <div class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          </div>
          <input id="password" :type="show?'text':'password'" name="password" required placeholder="••••••••"
                 class="input-field pl-10 pr-10" autocomplete="current-password">
          <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-secondary transition-colors">
            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
          </button>
        </div>
        @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Remember me --}}
      <label class="flex items-center gap-2.5 cursor-pointer">
        <input type="checkbox" name="remember" class="w-4 h-4 rounded" style="accent-color:#7C9DFF;">
        <span class="text-xs text-text-secondary">Remember me for 30 days</span>
      </label>

      {{-- Submit --}}
      <button type="submit" class="btn-primary w-full py-3 text-sm">Sign In</button>

      {{-- Divider --}}
      <div class="flex items-center gap-3">
        <div class="flex-1 h-px" style="background:rgba(255,255,255,0.08);"></div>
        <span class="text-xs text-text-muted">Or continue with</span>
        <div class="flex-1 h-px" style="background:rgba(255,255,255,0.08);"></div>
      </div>

      {{-- Social --}}
      <div class="grid grid-cols-2 gap-3">
        <button type="button" class="btn-secondary flex items-center justify-center gap-2 py-2.5" style="overflow:hidden;">
          <svg class="flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          <span class="text-xs font-medium">Google</span>
        </button>
        <button type="button" class="btn-secondary flex items-center justify-center gap-2 py-2.5" style="overflow:hidden;">
          <svg class="flex-shrink-0" width="16" height="16" viewBox="0 0 814 1000" fill="currentColor" style="color:#F5F7FF;">
            <path d="M788.1 340.9c-5.8 4.5-108.2 62.2-108.2 190.5 0 148.4 130.3 200.9 134.2 202.2-.6 3.2-20.7 71.9-68.7 141.9-42.8 61.6-87.5 123.1-155.5 123.1s-85.5-39.5-164-39.5c-76.5 0-103.7 40.8-165.9 40.8s-105-37.5-155.5-115.8c-42.3-65.9-78.3-169.1-78.3-267.7 0-169.1 109.9-258.8 217.6-258.8 66.1 0 121.2 43.4 162.7 43.4 39.5 0 101.1-46 176.3-46 28.5 0 130.9 2.6 198.3 99.2zm-234-181.5c31.1-36.9 53.1-88.1 53.1-139.3 0-7.1-.6-14.3-1.9-20.1-50.6 1.9-110.8 33.7-147.1 75.8-28.5 32.4-55.1 83.6-55.1 135.5 0 7.8 1.3 15.6 1.9 18.1 3.2.6 8.4 1.3 13.6 1.3 45.4 0 102.5-30.4 135.5-71.3z"/>
          </svg>
          <span class="text-xs font-medium">Apple</span>
        </button>
      </div>
    </form>
  </div>

  <p class="text-center text-xs text-text-muted mt-6">
    Don't have an account?
    <a href="{{ route('register') }}" class="font-medium" style="color:#7C9DFF;">Create an account</a>
  </p>

  {{-- Laravel concept tags --}}
  <div class="flex flex-wrap gap-2 justify-center mt-6">
    @foreach(['Authentication','Sessions','CSRF Protection','Validation'] as $tag)
    <span class="badge badge-violet text-xs">{{ $tag }}</span>
    @endforeach
  </div>
</div>
@endsection
