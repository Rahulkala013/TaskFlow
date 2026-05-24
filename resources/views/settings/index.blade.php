@extends('layouts.app')
@section('title','Settings')
@section('content')

<div class="mb-5">
  <h1 class="text-lg font-bold text-text-primary" style="letter-spacing:-0.01em;">Settings</h1>
  <p class="text-xs text-text-muted">Manage your account, preferences, and integrations.</p>
</div>

<div class="grid grid-cols-12 gap-5" x-data="{tab: '{{ session('tab', request()->query('tab', (session('errors') && (session('errors')->has('current_password') || session('errors')->has('password'))) ? 'security' : 'profile')) }}'}">
  {{-- Tab sidebar --}}
  <div class="col-span-3">
    <div class="card-static p-2 rounded-xl space-y-0.5">
      @foreach([['profile','Profile','M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],['notifications','Notifications','M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],['appearance','Appearance','M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],['security','Security','M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],['billing','Billing','M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z']] as [$id,$label,$icon])
      <button @click="tab='{{ $id }}'"
              :class="tab==='{{ $id }}' ? 'sidebar-item active' : 'sidebar-item'"
              class="w-full text-left">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}"/></svg>
        {{ $label }}
      </button>
      @endforeach
    </div>
  </div>

  {{-- Content panels --}}
  <div class="col-span-9">

    {{-- Profile --}}
    <div x-show="tab==='profile'" class="space-y-4">

      {{-- Photo Card (standalone — NOT inside the profile form) --}}
      <div class="card p-6">
        <h2 class="text-sm font-semibold text-text-primary mb-4">Profile Photo</h2>
        <div class="flex items-center gap-5">
          {{-- Avatar --}}
          @if(auth()->user()->profile_photo)
            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                 alt="Profile Photo"
                 class="w-16 h-16 rounded-2xl object-cover flex-shrink-0"
                 style="border:2px solid rgba(124,157,255,0.3);">
          @else
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-xl font-bold flex-shrink-0"
                 style="background:linear-gradient(135deg,#7B61FF,#7C9DFF);color:white;">
              {{ substr(auth()->user()->first_name ?? 'A', 0, 1) }}
            </div>
          @endif

          <div>
            <p class="text-sm font-semibold text-text-primary mb-0.5">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
            <p class="text-xs text-text-muted mb-3">{{ auth()->user()->email }}</p>
            <div class="flex gap-2 items-center">
              {{-- Upload Photo form --}}
              <form action="{{ route('settings.photo') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="photo" id="photo-input" class="hidden" accept="image/jpeg,image/png,image/gif,image/webp"
                       onchange="this.form.submit()">
                <button type="button" onclick="document.getElementById('photo-input').click()"
                        class="btn-secondary text-xs py-1.5 px-3">Upload Photo</button>
              </form>
              {{-- Remove form (only visible when photo exists) --}}
              @if(auth()->user()->profile_photo)
              <form action="{{ route('settings.photo.remove') }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-ghost text-xs py-1.5 px-3">Remove</button>
              </form>
              @endif
            </div>
            <p class="text-xs text-text-muted mt-1.5">JPG, PNG, GIF or WebP · Max 2 MB</p>
          </div>
        </div>
      </div>

      {{-- Profile Info Form --}}
      <form action="{{ route('settings.profile') }}" method="POST" class="card p-6">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-semibold text-text-primary mb-5">Profile Information</h2>
        <div class="grid grid-cols-2 gap-4">
          <div><label class="block text-xs text-text-secondary mb-1.5">First Name</label><input type="text" name="first_name" value="{{ old('first_name', auth()->user()->first_name) }}" class="input-field">@error('first_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror</div>
          <div><label class="block text-xs text-text-secondary mb-1.5">Last Name</label><input type="text" name="last_name" value="{{ old('last_name', auth()->user()->last_name) }}" class="input-field">@error('last_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror</div>
          <div class="col-span-2"><label class="block text-xs text-text-secondary mb-1.5">Email Address</label><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="input-field">@error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror</div>
          <div><label class="block text-xs text-text-secondary mb-1.5">Role</label><input type="text" name="role" value="{{ old('role', auth()->user()->role) }}" class="input-field"></div>
          <div><label class="block text-xs text-text-secondary mb-1.5">Timezone</label>
            <select name="timezone" class="input-field">
              <option value="UTC" {{ auth()->user()->timezone == 'UTC' ? 'selected' : '' }}>UTC+00:00 GMT</option>
              <option value="Asia/Kolkata" {{ auth()->user()->timezone == 'Asia/Kolkata' ? 'selected' : '' }}>UTC+05:30 India</option>
              <option value="America/New_York" {{ auth()->user()->timezone == 'America/New_York' ? 'selected' : '' }}>UTC-05:00 EST</option>
            </select>
          </div>
          <div class="col-span-2"><label class="block text-xs text-text-secondary mb-1.5">Bio</label><textarea name="bio" class="input-field" rows="2" placeholder="Tell your team about yourself…">{{ old('bio', auth()->user()->bio) }}</textarea></div>
        </div>
        <div class="flex justify-end gap-3 mt-5">
          <button type="reset" class="btn-ghost text-xs py-2 px-4">Discard</button>
          <button type="submit" class="btn-primary text-xs py-2 px-5">Save Changes</button>
        </div>
      </form>
    </div>


    {{-- Notifications --}}
    <div x-show="tab==='notifications'" class="space-y-4">
      <form action="{{ route('settings.preferences') }}" method="POST" class="card p-6" x-data="{ prefs: {{ json_encode((object)(auth()->user()->preferences ?? ['email_notifications'=>'1','task_reminders'=>'1','team_mentions'=>'1'])) }} }">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-semibold text-text-primary mb-5">Notification Preferences</h2>
        <div class="space-y-4">
          @foreach([['email_notifications','Email Notifications','Receive email for deadlines and digests'],['push_notifications','Push Notifications','Browser notifications for real-time updates'],['task_reminders','Task Reminders','Reminders 30 mins before due tasks'],['team_mentions','Team Mentions','Notify when someone mentions you'],['weekly_reports','Weekly Reports','Sunday summary of your productivity'],['marketing_emails','Marketing Emails','Product updates and tips']] as [$key,$pref,$desc])
          <div class="flex items-center justify-between py-3" style="border-bottom:1px solid rgba(255,255,255,0.05);">
            <div>
              <p class="text-xs font-medium text-text-primary">{{ $pref }}</p>
              <p class="text-xs text-text-muted">{{ $desc }}</p>
            </div>
            <input type="hidden" name="{{ $key }}" :value="prefs.{{ $key }} == '1' ? '1' : '0'">
            <button type="button" @click="prefs.{{ $key }} = prefs.{{ $key }} == '1' ? '0' : '1'" :class="prefs.{{ $key }} == '1' ? 'toggle on' : 'toggle'"></button>
          </div>
          @endforeach
        </div>
        <div class="mt-5 flex justify-end">
          <button type="submit" class="btn-primary text-xs py-2 px-5">Save Preferences</button>
        </div>
      </form>
    </div>

    {{-- Appearance --}}
    <div x-show="tab==='appearance'" class="space-y-4">
      <div class="card p-6">
        <h2 class="text-sm font-semibold text-text-primary mb-5">Appearance & Language</h2>
        <div class="mb-5">
          <p class="text-xs font-medium text-text-primary mb-3">Theme</p>
          <div class="grid grid-cols-3 gap-3" x-data="{ theme: localStorage.getItem('tf_theme') || 'dark' }"
               x-init="window._syncThemeCards = () => { theme = localStorage.getItem('tf_theme') || 'dark'; }">
            @foreach([['dark','Dark','#070B14'],['light','Light','#F8FAFC'],['system','System','linear-gradient(135deg,#070B14 50%,#F8FAFC 50%)']] as [$tid,$tname,$tbg])
            <div @click="
                  theme = '{{ $tid }}';
                  if ('{{ $tid }}' === 'system') {
                    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    var wantLight = !prefersDark;
                    var currentlyLight = document.documentElement.classList.contains('light');
                    if (wantLight !== currentlyLight) window.toggleTheme();
                    else if (window.showToast) showToast('System theme applied', 'success');
                  } else {
                    var wantLight = '{{ $tid }}' === 'light';
                    var currentlyLight = document.documentElement.classList.contains('light');
                    if (wantLight !== currentlyLight) window.toggleTheme();
                    else if (window.showToast) showToast('{{ $tname }} theme applied', 'success');
                  }"
                 class="p-3 rounded-xl cursor-pointer text-center transition-all"
                 :style="theme === '{{ $tid }}' ? 'background:rgba(124,157,255,0.08);border:2px solid rgba(124,157,255,0.5)' : 'background:var(--input-bg);border:1px solid var(--border)'">
              <div class="w-full h-10 rounded-lg mb-2" style="background:{{ $tbg }};"></div>
              <p class="text-xs" :class="theme === '{{ $tid }}' ? 'text-accent-blue font-semibold' : 'text-text-secondary'">{{ $tname }}</p>
            </div>
            @endforeach
          </div>
        </div>

        <div>
          <p class="text-xs font-medium text-text-primary mb-3">
            Font Size &nbsp;<span id="font-size-label" class="font-semibold" style="color:#7C9DFF;">14px</span>
          </p>
          <div class="flex items-center gap-4">
            <span class="text-text-muted font-medium" style="font-size:11px;">A</span>
            <input type="range" id="font-size-slider" min="12" max="20" step="1" value="14"
                   class="flex-1 cursor-pointer"
                   style="accent-color:#7C9DFF;"
                   oninput="
                     var s = parseInt(this.value);
                     document.documentElement.style.fontSize = s + 'px';
                     document.getElementById('font-size-label').textContent = s + 'px';
                     localStorage.setItem('tf_font_size', s);
                   ">
            <span class="text-text-muted font-medium" style="font-size:20px;">A</span>
          </div>
          <div class="flex justify-between mt-1.5">
            <span class="text-[10px] text-text-muted">Small (12px)</span>
            <span class="text-[10px] text-text-muted">Default (14px)</span>
            <span class="text-[10px] text-text-muted">Large (20px)</span>
          </div>
        </div>

        {{-- Init slider value from localStorage --}}
        <script>
          (function() {
            var saved = parseInt(localStorage.getItem('tf_font_size') || '14');
            var slider = document.getElementById('font-size-slider');
            var label  = document.getElementById('font-size-label');
            if (slider) { slider.value = saved; }
            if (label)  { label.textContent = saved + 'px'; }
            document.documentElement.style.fontSize = saved + 'px';
          })();
        </script>
      </div>
    </div>

    {{-- Security --}}
    <div x-show="tab==='security'" class="space-y-4">
      <div class="card p-6">
        <h2 class="text-sm font-semibold text-text-primary mb-5">Security Settings</h2>
        <form action="{{ route('settings.password') }}" method="POST" class="space-y-4">
          @csrf
          @method('PUT')
          <div><label class="block text-xs text-text-secondary mb-1.5">Current Password</label><input type="password" name="current_password" required placeholder="••••••••" class="input-field max-w-sm"></div>
          @error('current_password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          <div><label class="block text-xs text-text-secondary mb-1.5">New Password</label><input type="password" name="password" required placeholder="••••••••" class="input-field max-w-sm"></div>
          @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          <div><label class="block text-xs text-text-secondary mb-1.5">Confirm New Password</label><input type="password" name="password_confirmation" required placeholder="••••••••" class="input-field max-w-sm"></div>
          <button type="submit" class="btn-primary text-xs py-2 px-5">Update Password</button>
        </form>
        <div class="divider my-5"></div>
        <div class="flex items-center justify-between" x-data="{ enabled: false }">
          <div><p class="text-xs font-medium text-text-primary">Two-Factor Authentication</p><p class="text-xs text-text-muted">Add an extra layer of security to your account</p></div>
          <button type="button" @click="enabled = !enabled; showToast(enabled ? '2FA Enabled!' : '2FA Disabled', enabled ? 'success' : 'info')" 
                  :class="enabled ? 'btn-primary text-xs py-2 px-4' : 'btn-secondary text-xs py-2 px-4'" x-text="enabled ? 'Disable 2FA' : 'Enable 2FA'">Enable 2FA</button>
        </div>
        <div class="divider my-5"></div>
        <div>
          <p class="text-xs font-medium text-text-primary mb-3">Active Sessions</p>
          @foreach([['MacBook Pro · Safari','Mumbai, India','2 min ago','current'],['Windows · Chrome','Delhi, India','3 hr ago',''],['iPhone · Safari','Mumbai, India','Yesterday','']] as [$device,$loc,$time,$tag])
          <div class="flex items-center justify-between py-3" style="border-bottom:1px solid rgba(255,255,255,0.05);" x-data="{ show: true }" x-show="show" x-transition>
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:rgba(255,255,255,0.04);"><svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
              <div><p class="text-xs font-medium text-text-primary">{{ $device }}</p><p class="text-xs text-text-muted">{{ $loc }} · {{ $time }}</p></div>
            </div>
            @if($tag) <span class="badge badge-active">CURRENT</span>
            @else <button type="button" @click="show = false; showToast('Session revoked', 'success')" class="btn-danger text-xs py-1 px-3">Revoke</button>
            @endif
          </div>
          @endforeach
        </div>
      </div>
    </div>



    {{-- Billing --}}
    <div x-show="tab==='billing'"
         x-data="{
           currentPlan: 'Pro',
           planPrice: 12,
           billingCycle: 'monthly',
           planRenews: 'Aug 1, 2026',
           cardBrand: 'VISA',
           cardLast4: '4242',
           cardExpiry: '12/28',
           billingModalOpen: false,
           cardModalOpen: false,
           
           // Forms
           newCardNumber: '',
           newCardExpiry: '',
           newCardCVC: '',
           newCardName: '',
           
           selectedPlan: 'pro',
           selectedCycle: 'monthly',
           
           invoices: [
             { id: 'INV-2026-004', date: 'May 1, 2026', plan: 'Productivity Pro (Monthly)', amount: '$12.00', status: 'Paid' },
             { id: 'INV-2026-003', date: 'Apr 1, 2026', plan: 'Productivity Pro (Monthly)', amount: '$12.00', status: 'Paid' },
             { id: 'INV-2026-002', date: 'Mar 1, 2026', plan: 'Productivity Pro (Monthly)', amount: '$12.00', status: 'Paid' },
             { id: 'INV-2026-001', date: 'Feb 1, 2026', plan: 'Productivity Pro (Monthly)', amount: '$12.00', status: 'Paid' }
           ],
           
           openChangePlan() {
             this.selectedPlan = this.currentPlan.toLowerCase();
             this.selectedCycle = this.billingCycle;
             this.billingModalOpen = true;
           },
           
           confirmPlanChange() {
             this.billingCycle = this.selectedCycle;
             if (this.selectedPlan === 'free') {
               this.currentPlan = 'Free';
               this.planPrice = 0;
               this.planRenews = 'Downgraded';
             } else if (this.selectedPlan === 'pro') {
               this.currentPlan = 'Pro';
               this.planPrice = this.selectedCycle === 'monthly' ? 12 : 96;
               this.planRenews = this.selectedCycle === 'monthly' ? 'Renews Jul 1, 2026' : 'Renews Jun 1, 2027';
             } else if (this.selectedPlan === 'enterprise') {
               this.currentPlan = 'Enterprise';
               this.planPrice = this.selectedCycle === 'monthly' ? 49 : 399;
               this.planRenews = this.selectedCycle === 'monthly' ? 'Renews Jul 1, 2026' : 'Renews Jun 1, 2027';
             }
             
             // Add new invoice simulation
             const today = new Date();
             const dateStr = today.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
             const newInv = {
               id: 'INV-2026-00' + (this.invoices.length + 1),
               date: dateStr,
               plan: 'Productivity ' + this.currentPlan + ' (' + (this.billingCycle === 'monthly' ? 'Monthly' : 'Annual') + ')',
               amount: '$' + this.planPrice + '.00',
               status: 'Paid'
             };
             this.invoices.unshift(newInv);
             
             this.billingModalOpen = false;
             if (window.showToast) showToast('Plan updated to Productivity ' + this.currentPlan + '!', 'success');
           },
           
           openCardModal() {
             this.newCardNumber = '';
             this.newCardExpiry = '';
             this.newCardCVC = '';
             this.newCardName = '';
             this.cardModalOpen = true;
           },
           
           formatCardNumber(e) {
             let value = e.target.value.replace(/\D/g, '');
             let formatted = '';
             for (let i = 0; i < value.length && i < 16; i++) {
               if (i > 0 && i % 4 === 0) {
                 formatted += ' ';
               }
               formatted += value[i];
             }
             this.newCardNumber = formatted;
           },
           
           formatCardExpiry(e) {
             let value = e.target.value.replace(/\D/g, '');
             let formatted = '';
             if (value.length > 0) {
               formatted += value.substring(0, 2);
               if (value.length > 2) {
                 formatted += '/' + value.substring(2, 4);
               }
             }
             this.newCardExpiry = formatted;
           },
           
           detectCardBrand(number) {
             let cleaned = number.replace(/\D/g, '');
             if (cleaned.startsWith('4')) return 'VISA';
             if (/^(5[1-5]|2[2-7])/.test(cleaned)) return 'MASTERCARD';
             if (/^(34|37)/.test(cleaned)) return 'AMEX';
             return 'CARD';
           },
           
           confirmCardUpdate() {
             if (this.newCardNumber.replace(/\s/g, '').length < 16) {
               if (window.showToast) showToast('Please enter a valid 16-digit card number.', 'warning');
               return;
             }
             if (!/^\d{2}\/\d{2}$/.test(this.newCardExpiry)) {
               if (window.showToast) showToast('Please enter a valid expiry date (MM/YY).', 'warning');
               return;
             }
             if (this.newCardCVC.replace(/\D/g, '').length < 3) {
               if (window.showToast) showToast('Please enter a valid CVV.', 'warning');
               return;
             }
             if (!this.newCardName.trim()) {
               if (window.showToast) showToast('Please enter the cardholder name.', 'warning');
               return;
             }
             
             this.cardBrand = this.detectCardBrand(this.newCardNumber);
             this.cardLast4 = this.newCardNumber.slice(-4);
             this.cardExpiry = this.newCardExpiry;
             this.cardModalOpen = false;
             if (window.showToast) showToast('Payment method updated successfully!', 'success');
           },
           
           downloadReceipt(id) {
             if (window.showToast) showToast('Downloading invoice ' + id + '...', 'info');
             // Fake download trigger
             const link = document.createElement('a');
             link.href = '#';
             link.setAttribute('download', id + '.pdf');
             document.body.appendChild(link);
             setTimeout(() => {
               document.body.removeChild(link);
               if (window.showToast) showToast('Invoice ' + id + '.pdf downloaded!', 'success');
             }, 800);
           }
         }"
         class="space-y-4">
      
      {{-- Current Plan Card --}}
      <div class="card p-6">
        <div class="flex items-center justify-between mb-5">
          <h2 class="text-sm font-semibold text-text-primary">Billing & Plan</h2>
          <div class="flex items-center gap-2">
            <span class="badge badge-violet text-[10px]" x-show="currentPlan === 'Pro'">MOST POPULAR</span>
            <span class="badge badge-active text-[10px]" x-show="currentPlan === 'Enterprise'">ENTERPRISE</span>
          </div>
        </div>

        <div class="p-5 rounded-xl mb-6" style="background:linear-gradient(135deg,rgba(123,97,255,0.12),rgba(124,157,255,0.08));border:1px solid rgba(124,157,255,0.2);">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <p class="text-xs text-text-muted font-medium uppercase tracking-wider mb-0.5">CURRENT PLAN</p>
              <h3 class="text-lg font-bold text-text-primary flex items-center gap-2">
                Productivity <span x-text="currentPlan"></span>
                <span class="text-xs font-normal text-text-muted" x-show="currentPlan !== 'Free'">
                  (<span x-text="billingCycle === 'monthly' ? 'Monthly' : 'Annual'"></span> billing)
                </span>
              </h3>
              <p class="text-xs text-text-secondary mt-1">
                <span class="font-bold text-text-primary" x-text="currentPlan === 'Free' ? '$0' : '$' + planPrice + (billingCycle === 'monthly' ? '/mo' : '/yr')"></span>
                · <span x-text="planRenews"></span>
              </p>
            </div>
            <div class="flex gap-2">
              <button @click="openChangePlan()" class="btn-primary text-xs py-2 px-4">Change Plan</button>
              <button x-show="currentPlan !== 'Free'" @click="selectedPlan = 'free'; confirmPlanChange();" class="btn-ghost text-xs py-2 px-3 text-red-400 hover:text-red-300">Cancel Plan</button>
            </div>
          </div>
        </div>

        {{-- Simulated Usage Indicators --}}
        <div class="space-y-4 pt-2 border-t" style="border-color:rgba(255,255,255,0.06);">
          <h4 class="text-xs font-semibold text-text-secondary">Simulated Plan Usage</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Indicator 1 --}}
            <div>
              <div class="flex justify-between text-[11px] mb-1 font-medium">
                <span class="text-text-secondary">AI Credits (Tokens)</span>
                <span class="text-text-primary" x-text="currentPlan === 'Free' ? '100 / 100' : (currentPlan === 'Pro' ? '4,250 / 10,000' : '45,210 / Unlimited')"></span>
              </div>
              <div class="w-full h-1.5 rounded-full" style="background:rgba(255,255,255,0.05);">
                <div class="h-1.5 rounded-full transition-all duration-500" 
                     :style="{ 
                       background: 'linear-gradient(90deg,#7B61FF,#7C9DFF)', 
                       width: currentPlan === 'Free' ? '100%' : (currentPlan === 'Pro' ? '42.5%' : '15%') 
                     }">
                </div>
              </div>
            </div>
            {{-- Indicator 2 --}}
            <div>
              <div class="flex justify-between text-[11px] mb-1 font-medium">
                <span class="text-text-secondary">Active Projects</span>
                <span class="text-text-primary" x-text="currentPlan === 'Free' ? '3 / 3' : (currentPlan === 'Pro' ? '6 / 10' : '24 / Unlimited')"></span>
              </div>
              <div class="w-full h-1.5 rounded-full" style="background:rgba(255,255,255,0.05);">
                <div class="h-1.5 rounded-full transition-all duration-500" 
                     :style="{ 
                       background: 'linear-gradient(90deg,#7B61FF,#7C9DFF)', 
                       width: currentPlan === 'Free' ? '100%' : (currentPlan === 'Pro' ? '60%' : '8%') 
                     }">
                </div>
              </div>
            </div>
            {{-- Indicator 3 --}}
            <div>
              <div class="flex justify-between text-[11px] mb-1 font-medium">
                <span class="text-text-secondary">File Storage</span>
                <span class="text-text-primary" x-text="currentPlan === 'Free' ? '50 MB / 50 MB' : (currentPlan === 'Pro' ? '1.2 GB / 5 GB' : '14 GB / Unlimited')"></span>
              </div>
              <div class="w-full h-1.5 rounded-full" style="background:rgba(255,255,255,0.05);">
                <div class="h-1.5 rounded-full transition-all duration-500" 
                     :style="{ 
                       background: 'linear-gradient(90deg,#7B61FF,#7C9DFF)', 
                       width: currentPlan === 'Free' ? '100%' : (currentPlan === 'Pro' ? '24%' : '5%') 
                     }">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Payment Method Card --}}
      <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-xs font-semibold text-text-primary">Payment Method</h3>
            <p class="text-[11px] text-text-muted">Manage your default payment details</p>
          </div>
          <button @click="openCardModal()" class="btn-secondary text-xs py-1.5 px-3">Update Card</button>
        </div>

        <div class="flex items-center gap-4 p-4 rounded-xl" style="background:rgba(255,255,255,0.01);border:1px solid var(--border);">
          <div class="w-12 h-8 rounded flex items-center justify-center flex-shrink-0" 
               :style="{ 
                 background: cardBrand === 'VISA' ? 'rgba(37,99,235,0.15)' : (cardBrand === 'MASTERCARD' ? 'rgba(239,68,68,0.15)' : (cardBrand === 'AMEX' ? 'rgba(16,185,129,0.15)' : 'rgba(255,255,255,0.05)')),
                 border: '1px solid ' + (cardBrand === 'VISA' ? 'rgba(37,99,235,0.3)' : (cardBrand === 'MASTERCARD' ? 'rgba(239,68,68,0.3)' : (cardBrand === 'AMEX' ? 'rgba(16,185,129,0.3)' : 'rgba(255,255,255,0.1)')))
               }">
            <span class="text-[10px] font-extrabold tracking-wider" 
                  :style="{ 
                    color: cardBrand === 'VISA' ? '#3B82F6' : (cardBrand === 'MASTERCARD' ? '#EF4444' : (cardBrand === 'AMEX' ? '#10B981' : 'var(--text-secondary)'))
                  }" 
                  x-text="cardBrand">
            </span>
          </div>
          <div>
            <p class="text-xs font-medium text-text-primary">
              <span x-text="cardBrand"></span> ending in <span x-text="cardLast4"></span>
            </p>
            <p class="text-[10px] text-text-muted">Expires <span x-text="cardExpiry"></span></p>
          </div>
          <span class="badge badge-active text-[10px] ml-auto">DEFAULT</span>
        </div>
      </div>

      {{-- Billing History Table --}}
      <div class="card p-6">
        <h3 class="text-xs font-semibold text-text-primary mb-1">Billing History</h3>
        <p class="text-[11px] text-text-muted mb-4">View and download your past subscription receipts.</p>
        
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr style="border-bottom: 1px solid var(--border);">
                <th class="py-2.5 font-semibold text-text-muted">Invoice ID</th>
                <th class="py-2.5 font-semibold text-text-muted">Date</th>
                <th class="py-2.5 font-semibold text-text-muted">Plan</th>
                <th class="py-2.5 font-semibold text-text-muted">Amount</th>
                <th class="py-2.5 font-semibold text-text-muted">Status</th>
                <th class="py-2.5 font-semibold text-text-muted text-right">Receipt</th>
              </tr>
            </thead>
            <tbody>
              <template x-for="inv in invoices" :key="inv.id">
                <tr class="hover:bg-white/[0.01] transition-colors" style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                  <td class="py-3 font-mono font-medium text-text-primary" x-text="inv.id"></td>
                  <td class="py-3 text-text-secondary" x-text="inv.date"></td>
                  <td class="py-3 text-text-secondary" x-text="inv.plan"></td>
                  <td class="py-3 text-text-primary font-medium" x-text="inv.amount"></td>
                  <td class="py-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-500/15 text-green-400 border border-green-500/20" x-text="inv.status"></span>
                  </td>
                  <td class="py-3 text-right">
                    <button @click="downloadReceipt(inv.id)" class="text-xs font-semibold text-accent-violet hover:text-accent-violet/80 transition-colors inline-flex items-center gap-1">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                      PDF
                    </button>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
      </div>

      {{-- ── CHANGE PLAN MODAL ──────────────────────────── --}}
      <div x-show="billingModalOpen" x-cloak class="modal-overlay">
        <div @click.away="billingModalOpen = false" class="modal-box max-w-2xl relative" style="width: 95%; max-width: 680px; background: var(--bg-card);">
          <button @click="billingModalOpen = false" class="absolute top-4 right-4 text-text-muted hover:text-text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>

          <h3 class="text-base font-bold text-text-primary mb-1">Upgrade or Change Plan</h3>
          <p class="text-xs text-text-secondary mb-5">Select a plan that fits your productivity requirements.</p>

          {{-- Monthly / Yearly Toggle --}}
          <div class="flex justify-center mb-6">
            <div class="inline-flex items-center p-1 rounded-xl" style="background:rgba(255,255,255,0.03);border:1px solid var(--border);">
              <button @click="selectedCycle = 'monthly'"
                      :class="selectedCycle === 'monthly' ? 'bg-accent-violet text-white shadow-sm' : 'text-text-secondary hover:text-text-primary'"
                      class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all">
                Monthly
              </button>
              <button @click="selectedCycle = 'yearly'"
                      :class="selectedCycle === 'yearly' ? 'bg-accent-violet text-white shadow-sm' : 'text-text-secondary hover:text-text-primary'"
                      class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center gap-1">
                Yearly
                <span class="text-[9px] bg-green-500/20 text-green-400 px-1.5 py-0.5 rounded-md font-bold">-20%</span>
              </button>
            </div>
          </div>

          {{-- Plans Grid --}}
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            {{-- Plan: Free --}}
            <div class="border rounded-xl p-4 flex flex-col justify-between relative transition-all duration-200"
                 :class="selectedPlan === 'free' ? 'border-accent-violet bg-accent-violet/5' : 'border-border bg-white/[0.01]'"
                 @click="selectedPlan = 'free'" style="cursor: pointer;">
              <div>
                <div class="flex justify-between items-center mb-2">
                  <h4 class="text-xs font-bold text-text-primary">Free</h4>
                  <span class="text-[9px] bg-white/10 text-text-primary px-1.5 py-0.5 rounded-full font-medium" x-show="currentPlan === 'Free'">Active</span>
                </div>
                <div class="mb-3">
                  <span class="text-xl font-bold text-text-primary">$0</span>
                  <span class="text-[10px] text-text-muted">/forever</span>
                </div>
                <ul class="space-y-1.5 text-[10px] text-text-secondary mb-4">
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>3 Active Projects</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Basic Task List</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>100 AI Credits</li>
                </ul>
              </div>
              <div class="w-full text-center">
                <input type="radio" name="plan_select" value="free" x-model="selectedPlan" class="hidden">
                <span class="w-full text-xs font-semibold py-1.5 px-3 block rounded-lg transition-all"
                      :class="selectedPlan === 'free' ? 'btn-primary' : 'btn-secondary'">
                  Select Free
                </span>
              </div>
            </div>

            {{-- Plan: Pro --}}
            <div class="border rounded-xl p-4 flex flex-col justify-between relative transition-all duration-200"
                 :class="selectedPlan === 'pro' ? 'border-accent-violet bg-accent-violet/5' : 'border-border bg-white/[0.01]'"
                 @click="selectedPlan = 'pro'" style="cursor: pointer;">
              <div class="absolute -top-2.5 left-1/2 -translate-x-1/2 bg-accent-violet text-white text-[8px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Popular</div>
              <div>
                <div class="flex justify-between items-center mb-2 mt-1">
                  <h4 class="text-xs font-bold text-text-primary">Pro</h4>
                  <span class="text-[9px] bg-white/10 text-text-primary px-1.5 py-0.5 rounded-full font-medium" x-show="currentPlan === 'Pro'">Active</span>
                </div>
                <div class="mb-3">
                  <span class="text-xl font-bold text-text-primary" x-text="selectedCycle === 'monthly' ? '$12' : '$8' "></span>
                  <span class="text-[10px] text-text-muted" x-text="selectedCycle === 'monthly' ? '/mo' : '/mo (billed annually)'"></span>
                </div>
                <ul class="space-y-1.5 text-[10px] text-text-secondary mb-4">
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>10 Active Projects</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Unlimited Tasks</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>10,000 AI Credits</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Calendar & Reminders</li>
                </ul>
              </div>
              <div class="w-full text-center">
                <input type="radio" name="plan_select" value="pro" x-model="selectedPlan" class="hidden">
                <span class="w-full text-xs font-semibold py-1.5 px-3 block rounded-lg transition-all"
                      :class="selectedPlan === 'pro' ? 'btn-primary' : 'btn-secondary'">
                  Select Pro
                </span>
              </div>
            </div>

            {{-- Plan: Enterprise --}}
            <div class="border rounded-xl p-4 flex flex-col justify-between relative transition-all duration-200"
                 :class="selectedPlan === 'enterprise' ? 'border-accent-violet bg-accent-violet/5' : 'border-border bg-white/[0.01]'"
                 @click="selectedPlan = 'enterprise'" style="cursor: pointer;">
              <div>
                <div class="flex justify-between items-center mb-2">
                  <h4 class="text-xs font-bold text-text-primary">Enterprise</h4>
                  <span class="text-[9px] bg-white/10 text-text-primary px-1.5 py-0.5 rounded-full font-medium" x-show="currentPlan === 'Enterprise'">Active</span>
                </div>
                <div class="mb-3">
                  <span class="text-xl font-bold text-text-primary" x-text="selectedCycle === 'monthly' ? '$49' : '$33' "></span>
                  <span class="text-[10px] text-text-muted" x-text="selectedCycle === 'monthly' ? '/mo' : '/mo (billed annually)'"></span>
                </div>
                <ul class="space-y-1.5 text-[10px] text-text-secondary mb-4">
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Unlimited Projects</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Unlimited AI Credits</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Dedicated AI Assistant</li>
                  <li class="flex items-center gap-1.5"><svg class="w-3 h-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Team Admin Controls</li>
                </ul>
              </div>
              <div class="w-full text-center">
                <input type="radio" name="plan_select" value="enterprise" x-model="selectedPlan" class="hidden">
                <span class="w-full text-xs font-semibold py-1.5 px-3 block rounded-lg transition-all"
                      :class="selectedPlan === 'enterprise' ? 'btn-primary' : 'btn-secondary'">
                  Select Enterprise
                </span>
              </div>
            </div>
          </div>

          <div class="flex justify-end gap-3 mt-6 pt-4 border-t" style="border-color:rgba(255,255,255,0.06);">
            <button type="button" @click="billingModalOpen = false" class="btn-ghost text-xs py-2 px-4">Cancel</button>
            <button type="button" @click="confirmPlanChange()" class="btn-primary text-xs py-2 px-5">Confirm Plan</button>
          </div>
        </div>
      </div>

      {{-- ── UPDATE PAYMENT METHOD MODAL ──────────────────────────── --}}
      <div x-show="cardModalOpen" x-cloak class="modal-overlay">
        <div @click.away="cardModalOpen = false" class="modal-box max-w-md relative" style="background: var(--bg-card);">
          <button @click="cardModalOpen = false" class="absolute top-4 right-4 text-text-muted hover:text-text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>

          <h3 class="text-base font-bold text-text-primary mb-1">Update Payment Method</h3>
          <p class="text-xs text-text-secondary mb-5">Change the credit card used for automatic plan renewals.</p>

          {{-- GORGEOUS LIVE CARD PREVIEW --}}
          <div class="relative w-full h-44 rounded-2xl p-5 text-white overflow-hidden mb-5 select-none"
               style="background: linear-gradient(135deg, #1e1b4b 0%, #311042 50%, #4c1d95 100%); border: 1px solid rgba(255,255,255,0.12);">
            <div class="absolute inset-0 bg-white/[0.02] backdrop-blur-[0.5px]"></div>
            <div class="relative z-10 flex flex-col h-full justify-between">
              <div class="flex justify-between items-start">
                <div>
                  <p class="text-[9px] uppercase tracking-widest text-white/50 mb-0.5">Payment Card</p>
                  <span class="text-xs font-black tracking-wider text-accent-violet" x-text="detectCardBrand(newCardNumber) || 'CARD'"></span>
                </div>
                {{-- Microchip SVG --}}
                <div class="w-9 h-7 rounded-md bg-amber-500/10 border border-amber-500/30 flex flex-col gap-0.5 p-1 justify-center">
                  <div class="w-full h-1 bg-amber-500/30 rounded-sm"></div>
                  <div class="w-full h-1 bg-amber-500/30 rounded-sm"></div>
                  <div class="w-full h-1 bg-amber-500/30 rounded-sm"></div>
                </div>
              </div>
              
              <div>
                <p class="text-base tracking-widest font-mono text-white/95" x-text="newCardNumber || '•••• •••• •••• ••••'"></p>
              </div>
              
              <div class="flex justify-between items-end">
                <div>
                  <p class="text-[8px] uppercase tracking-wider text-white/40 mb-0.5">Cardholder</p>
                  <p class="text-xs font-semibold truncate max-w-[190px]" x-text="newCardName.toUpperCase() || 'YOUR NAME'"></p>
                </div>
                <div class="text-right">
                  <p class="text-[8px] uppercase tracking-wider text-white/40 mb-0.5">Expires</p>
                  <p class="text-xs font-semibold font-mono" x-text="newCardExpiry || 'MM/YY'"></p>
                </div>
              </div>
            </div>
          </div>

          {{-- Card Fields Form --}}
          <div class="space-y-3.5">
            <div>
              <label class="block text-[11px] text-text-secondary mb-1.5 font-medium">Cardholder Name</label>
              <input type="text" x-model="newCardName" placeholder="John Doe" class="input-field">
            </div>
            
            <div>
              <label class="block text-[11px] text-text-secondary mb-1.5 font-medium">Card Number</label>
              <input type="text" :value="newCardNumber" @input="formatCardNumber($event)" maxlength="19" placeholder="4242 4242 4242 4242" class="input-field font-mono">
            </div>

            <div class="grid grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[11px] text-text-secondary mb-1.5 font-medium">Expiry Date</label>
                <input type="text" :value="newCardExpiry" @input="formatCardExpiry($event)" maxlength="5" placeholder="MM/YY" class="input-field font-mono">
              </div>
              <div>
                <label class="block text-[11px] text-text-secondary mb-1.5 font-medium">CVV / CVC</label>
                <input type="password" x-model="newCardCVC" maxlength="4" placeholder="•••" class="input-field font-mono">
              </div>
            </div>
          </div>

          <div class="flex justify-end gap-3 mt-6 pt-4 border-t" style="border-color:rgba(255,255,255,0.06);">
            <button type="button" @click="cardModalOpen = false" class="btn-ghost text-xs py-2 px-4">Cancel</button>
            <button type="button" @click="confirmCardUpdate()" class="btn-primary text-xs py-2 px-5">Save Payment Method</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Laravel concepts --}}
    <div class="card-static p-4 rounded-xl">
      <p class="section-label mb-2">Laravel Concepts</p>
      <div class="flex flex-wrap gap-1.5">
        @foreach(['Localization','Session Management','Request Validation','Form Requests','Middleware','API Tokens'] as $c)
        <span class="badge badge-violet">{{ $c }}</span>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
