@extends('layouts.auth')
@section('title', 'TaskFlow – Reset Password')
@section('auth-content')
<div class="w-full max-w-md animate-fade-in">
  <div class="mb-8">
    <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-5"
         style="background:linear-gradient(135deg,rgba(123,97,255,0.2),rgba(124,157,255,0.1));border:1px solid rgba(124,157,255,0.2);">
      <svg class="w-6 h-6" style="color:#7C9DFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
      </svg>
    </div>
    <h1 class="text-2xl font-bold text-text-primary mb-1" style="letter-spacing:-0.02em;">Reset your password</h1>
    <p class="text-sm text-text-secondary">Enter your email and we'll send you a secure reset link.</p>
  </div>

  <div class="card-static p-7 rounded-2xl" style="background:rgba(18,24,38,0.6);backdrop-filter:blur(20px);">
    <form action="#" method="POST" class="space-y-5">
      @csrf
      <div>
        <label class="block text-xs font-medium text-text-secondary mb-1.5">Email Address</label>
        <div class="relative">
          <div class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </div>
          <input type="email" name="email" placeholder="name@company.com" class="input-field pl-10">
        </div>
      </div>
      <button type="submit" class="btn-primary w-full py-3 text-sm">Send Reset Link</button>
    </form>
    <div class="mt-5 p-4 rounded-xl" style="background:rgba(124,157,255,0.06);border:1px solid rgba(124,157,255,0.15);">
      <div class="flex items-start gap-3">
        <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#7C9DFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-xs text-text-secondary leading-relaxed">We'll send you an email with a secure link valid for 60 minutes. Check your spam folder if you don't see it.</p>
      </div>
    </div>
  </div>

  <p class="text-center text-xs text-text-muted mt-6">
    Remember your password?
    <a href="{{ route('login') }}" class="font-medium" style="color:#7C9DFF;">Back to sign in</a>
  </p>

  <div class="flex flex-wrap gap-2 justify-center mt-4">
    @foreach(['Password Reset','Email Notifications','Token Validation','Sessions'] as $tag)
    <span class="badge badge-medium">{{ $tag }}</span>
    @endforeach
  </div>
</div>
@endsection
