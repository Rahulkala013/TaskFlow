<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="TaskFlow – Sign in to your productivity workspace" />
  <title>@yield('title', 'TaskFlow – Sign In')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
</head>
<body class="min-h-screen bg-bg" style="background:#070B14;">
  <div class="min-h-screen flex">
    <!-- LEFT: Branding Panel -->
    <div class="hidden lg:flex lg:w-[45%] flex-col items-center justify-center p-12 relative overflow-hidden"
         style="background: linear-gradient(135deg, #0A0F1C 0%, #0D1320 60%, #070B14 100%);">
      <!-- Ambient glow blobs -->
      <div class="absolute top-1/4 left-1/4 w-80 h-80 rounded-full pointer-events-none"
           style="background: radial-gradient(ellipse, rgba(123,97,255,0.18) 0%, transparent 70%); filter: blur(40px);"></div>
      <div class="absolute bottom-1/3 right-1/4 w-60 h-60 rounded-full pointer-events-none"
           style="background: radial-gradient(ellipse, rgba(79,209,255,0.12) 0%, transparent 70%); filter: blur(40px);"></div>

      <div class="relative z-10 flex flex-col items-center text-center max-w-sm">
        <!-- 3D Orb Illustration -->
        <div class="mb-8 relative" style="animation: float 6s ease-in-out infinite;">
          <div class="w-56 h-56 rounded-2xl overflow-hidden relative"
               style="background: linear-gradient(135deg, #121826, #182235); border: 1px solid rgba(255,255,255,0.08);">
            <!-- Abstract 3D orb SVG -->
            <svg viewBox="0 0 240 240" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <radialGradient id="orb1" cx="40%" cy="35%" r="55%">
                  <stop offset="0%" stop-color="#6ee7e7" stop-opacity="0.9"/>
                  <stop offset="60%" stop-color="#4FD1FF" stop-opacity="0.4"/>
                  <stop offset="100%" stop-color="#0D1320" stop-opacity="0.1"/>
                </radialGradient>
                <radialGradient id="orb2" cx="50%" cy="50%" r="50%">
                  <stop offset="0%" stop-color="#7B61FF" stop-opacity="0.7"/>
                  <stop offset="100%" stop-color="#0D1320" stop-opacity="0"/>
                </radialGradient>
                <radialGradient id="orb3" cx="60%" cy="40%" r="45%">
                  <stop offset="0%" stop-color="#22C55E" stop-opacity="0.5"/>
                  <stop offset="100%" stop-color="transparent"/>
                </radialGradient>
                <filter id="blur1"><feGaussianBlur stdDeviation="3"/></filter>
              </defs>
              <!-- Platform rings -->
              <ellipse cx="120" cy="175" rx="75" ry="12" fill="none" stroke="rgba(79,209,255,0.3)" stroke-width="1"/>
              <ellipse cx="120" cy="168" rx="60" ry="9" fill="none" stroke="rgba(79,209,255,0.2)" stroke-width="1"/>
              <ellipse cx="120" cy="162" rx="45" ry="7" fill="none" stroke="rgba(123,97,255,0.3)" stroke-width="1"/>
              <ellipse cx="120" cy="157" rx="30" ry="5" fill="none" stroke="rgba(123,97,255,0.4)" stroke-width="1.5"/>
              <!-- Main large orb -->
              <circle cx="120" cy="110" r="52" fill="url(#orb1)" filter="url(#blur1)"/>
              <circle cx="120" cy="110" r="44" fill="rgba(79,209,255,0.08)"/>
              <circle cx="110" cy="100" r="28" fill="url(#orb2)" opacity="0.7"/>
              <!-- Highlight -->
              <ellipse cx="106" cy="93" rx="12" ry="8" fill="rgba(255,255,255,0.35)" style="filter:blur(2px)"/>
              <!-- Small satellite orbs -->
              <circle cx="82" cy="72" r="14" fill="url(#orb1)" opacity="0.85" filter="url(#blur1)"/>
              <ellipse cx="80" cy="69" rx="5" ry="3" fill="rgba(255,255,255,0.4)" style="filter:blur(1px)"/>
              <circle cx="165" cy="65" r="10" fill="url(#orb2)" opacity="0.8"/>
              <ellipse cx="163" cy="62" rx="3.5" ry="2" fill="rgba(255,255,255,0.35)" style="filter:blur(1px)"/>
              <circle cx="155" cy="145" r="8" fill="url(#orb3)" opacity="0.7"/>
              <circle cx="72" cy="148" r="6" fill="url(#orb2)" opacity="0.6"/>
              <!-- Ambient glow -->
              <circle cx="120" cy="120" r="80" fill="url(#orb2)" opacity="0.07"/>
            </svg>
          </div>
        </div>

        <!-- Branding -->
        <div class="flex items-center gap-2 mb-4">
          <div class="w-8 h-8 rounded-lg flex items-center justify-center"
               style="background: linear-gradient(135deg,#7B61FF,#7C9DFF);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <span class="text-xl font-bold text-text-primary">TaskFlow</span>
        </div>

        <h2 class="text-2xl font-bold text-text-primary mb-3" style="letter-spacing:-0.02em;">
          Master your time.
        </h2>
        <p class="text-text-secondary text-sm leading-relaxed mb-8">
          The ultimate workspace for high-performance teams managing complex workflows.
        </p>

        <!-- Feature pills -->
        <div class="flex gap-3 flex-wrap justify-center">
          <div class="glass flex items-center gap-2 px-4 py-2 rounded-full">
            <svg class="w-3.5 h-3.5 text-accent-green" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-xs text-text-secondary font-medium">Efficient</span>
          </div>
          <div class="glass flex items-center gap-2 px-4 py-2 rounded-full">
            <svg class="w-3.5 h-3.5 text-accent-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span class="text-xs text-text-secondary font-medium">Scalable</span>
          </div>
          <div class="glass flex items-center gap-2 px-4 py-2 rounded-full">
            <svg class="w-3.5 h-3.5 text-accent-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <span class="text-xs text-text-secondary font-medium">Secure</span>
          </div>
        </div>
      </div>

      <!-- Laravel concept badge -->
      <div class="absolute bottom-6 left-6 right-6">
        <div class="glass rounded-xl p-3 flex items-center gap-3">
          <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0"
               style="background:rgba(239,68,68,0.15); border:1px solid rgba(239,68,68,0.3);">
            <svg class="w-4 h-4" viewBox="0 0 50 52" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M49.626 11.564a.809.809 0 01.028.209v10.972a.8.8 0 01-.402.694l-9.209 5.302V39.25c0 .286-.152.55-.4.694L20.42 51.01c-.044.025-.092.041-.14.058-.018.006-.035.017-.054.022a.805.805 0 01-.41 0c-.022-.006-.042-.018-.063-.026-.045-.016-.09-.03-.132-.054L.402 39.944A.801.801 0 010 39.25V6.334c0-.072.01-.143.028-.212.006-.024.02-.045.028-.068.015-.042.029-.085.051-.124.015-.026.037-.047.055-.071.023-.032.044-.065.071-.093.023-.023.053-.04.079-.06.029-.022.055-.047.088-.064h.001L10.22.28a.8.8 0 01.8 0l9.2 5.308h.001c.032.018.057.043.086.064.026.02.055.038.078.06.028.029.048.062.072.094.017.024.04.045.054.071.023.04.036.082.052.124.008.023.022.044.028.068a.809.809 0 01.028.209v20.559l8.008-4.618V11.563c0-.072.01-.143.028-.212.007-.024.02-.045.028-.068.016-.042.03-.085.052-.124.015-.026.037-.047.054-.071.024-.032.044-.065.072-.093.023-.023.052-.04.078-.06.03-.022.055-.047.088-.064h.001l9.2-5.308a.8.8 0 01.8 0l9.2 5.308c.034.018.06.043.089.065.026.02.054.037.077.06.028.028.048.062.072.093.018.025.04.046.054.072.023.039.036.082.052.124.008.023.022.044.028.068zm-1.574 10.718V13.8l-3.363 1.94-4.646 2.678v8.482l8.01-4.618zM38.614 39.05V30.56l-4.57 2.614-13.08 7.486v8.567l17.65-10.177zM1.602 7.719v31.531L19.2 49.396v-8.57l-9.204-5.256-.002-.002-.002-.002c-.031-.018-.057-.044-.086-.066-.025-.02-.054-.036-.076-.058l-.002-.003c-.026-.025-.044-.056-.066-.084-.02-.027-.044-.05-.06-.078l-.001-.003c-.018-.03-.029-.066-.042-.1-.013-.032-.03-.062-.038-.095v-.002c-.01-.038-.012-.078-.016-.117-.004-.03-.012-.06-.012-.09v-.002-21.568L4.965 9.658 1.602 7.72zm8.81-5.994L2.405 6.334l8.005 4.617 8.006-4.617-8.006-4.609zM16.07 38.18l4.647-2.679 3.363-1.94v-8.44l-4.648 2.678-3.362 1.94v8.441zM28.262 8.394l-8.006 4.617 8.006 4.617 8.005-4.617-8.005-4.617zm-.8 10.173l-4.646-2.678-3.363-1.94v8.484l4.646 2.676 3.363 1.94V18.567zm9.6 5.283l-8.007 4.618v8.484l8.006-4.619v-8.483z" fill="#EF4444"/>
            </svg>
          </div>
          <div>
            <p class="text-xs text-text-primary font-semibold">Powered by Laravel 11</p>
            <p class="text-xs text-text-muted">MVC · Blade · Eloquent · REST APIs</p>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Auth Form Panel -->
    <div class="flex-1 flex flex-col items-center justify-center p-8"
         style="background:#070B14;">
      @yield('auth-content')
    </div>
  </div>

  @stack('scripts')
</body>
</html>
