@extends('layouts.auth')
@section('title', 'TaskFlow – Create Account')
@section('auth-content')
<div class="w-full max-w-md animate-fade-in">
  <div class="mb-8">
    <h1 class="text-2xl font-bold text-text-primary mb-1" style="letter-spacing:-0.02em;">Create your account</h1>
    <p class="text-sm text-text-secondary">Start your productivity journey today.</p>
  </div>

  <div class="card-static p-7 rounded-2xl" style="background:rgba(18,24,38,0.6);backdrop-filter:blur(20px);">
    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
      @csrf
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-medium text-text-secondary mb-1.5">First Name</label>
          <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Alex" class="input-field">
          @error('first_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-medium text-text-secondary mb-1.5">Last Name</label>
          <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Mercer" class="input-field">
          @error('last_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
      </div>
      <div>
        <label class="block text-xs font-medium text-text-secondary mb-1.5">Email Address</label>
        <div class="relative">
          <div class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </div>
          <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@company.com" class="input-field pl-10">
        </div>
        @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
      </div>
      <div x-data="{show:false}">
        <label class="block text-xs font-medium text-text-secondary mb-1.5">Password</label>
        <div class="relative">
          <div class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          </div>
          <input :type="show?'text':'password'" name="password" required placeholder="Min. 8 characters" class="input-field pl-10 pr-10">
          <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
          </button>
        </div>
        @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        {{-- Password strength --}}
        <div class="flex gap-1 mt-2">
          @for($i=0;$i<4;$i++)
          <div class="flex-1 h-1 rounded-full" style="background:rgba(255,255,255,0.08);"></div>
          @endfor
        </div>
      </div>
      <div>
        <label class="block text-xs font-medium text-text-secondary mb-1.5">Confirm Password</label>
        <input type="password" name="password_confirmation" required placeholder="Repeat password" class="input-field">
      </div>
      <label class="flex items-start gap-2.5 cursor-pointer mt-1">
        <input type="checkbox" name="terms" required class="w-4 h-4 rounded mt-0.5" style="accent-color:#7C9DFF;">
        <span class="text-xs text-text-secondary">I agree to the <a href="#" class="font-medium" style="color:#7C9DFF;">Terms of Service</a> and <a href="#" class="font-medium" style="color:#7C9DFF;">Privacy Policy</a></span>
      </label>
      <button type="submit" class="btn-primary w-full py-3 text-sm">Create Account</button>
    </form>
  </div>

  <p class="text-center text-xs text-text-muted mt-6">
    Already have an account?
    <a href="{{ route('login') }}" class="font-medium" style="color:#7C9DFF;">Sign in</a>
  </p>

  <div class="flex flex-wrap gap-2 justify-center mt-4">
    @foreach(['Form Validation','Eloquent ORM','Password Hashing','CSRF'] as $tag)
    <span class="badge badge-blue">{{ $tag }}</span>
    @endforeach
  </div>
</div>
@endsection
