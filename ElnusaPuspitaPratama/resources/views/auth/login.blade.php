<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Sign In</h1>
        <p class="text-sm text-slate-400 mt-1">Access the EPP Admin & Realtime Dashboard</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form id="supabaseLoginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div id="sbLoginError" class="hidden p-3 rounded-xl bg-rose-500/15 text-sm text-rose-300 border border-rose-500/30"></div>
        <div id="sbLoginSuccess" class="hidden p-3 rounded-xl bg-emerald-500/15 text-sm text-emerald-300 border border-emerald-500/30"></div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="admin@epp.uccca.site"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-700 bg-slate-950 text-emerald-500 focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-xs text-slate-400">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('register'))
                <a class="text-xs text-emerald-400 hover:text-emerald-300 transition" href="{{ route('register') }}">
                    Create account →
                </a>
            @endif
        </div>

        <button id="sbLoginBtn" type="submit"
            class="w-full mt-2 py-3 px-4 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm tracking-wide transition shadow-lg shadow-emerald-500/20 active:scale-[0.97]">
            {{ __('LOG IN') }}
        </button>
    </form>

    <script>
        document.getElementById('supabaseLoginForm')?.addEventListener('submit', async (e) => {
            if (!window.supabaseClient) return;
            e.preventDefault();

            const btn = document.getElementById('sbLoginBtn');
            const errBox = document.getElementById('sbLoginError');
            const okBox = document.getElementById('sbLoginSuccess');
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            errBox.classList.add('hidden');
            okBox.classList.add('hidden');
            btn.disabled = true;

            try {
                const { data, error } = await window.supabaseClient.auth.signInWithPassword({ email, password });
                if (error) throw new Error(error.message);

                const res = await fetch("{{ route('auth.supabase.session') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ access_token: data.session.access_token }),
                });

                const payload = await res.json();
                if (!res.ok || !payload.ok) {
                    throw new Error(payload.error || 'Failed to sync Supabase session.');
                }

                okBox.textContent = 'Authenticated via Supabase! Redirecting...';
                okBox.classList.remove('hidden');
                window.location.href = payload.redirect || '/admin';
            } catch (err) {
                errBox.textContent = err.message;
                errBox.classList.remove('hidden');
                btn.disabled = false;
            }
        });
    </script>
</x-guest-layout>
