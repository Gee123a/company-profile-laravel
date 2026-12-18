<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Create Account</h1>
        <p class="text-sm text-slate-400 mt-1">Register via Supabase Auth for EPP Portal</p>
    </div>

    <form id="supabaseRegisterForm" method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div id="sbRegError" class="hidden p-3 rounded-xl bg-rose-500/15 text-sm text-rose-300 border border-rose-500/30"></div>
        <div id="sbRegSuccess" class="hidden p-3 rounded-xl bg-emerald-500/15 text-sm text-emerald-300 border border-emerald-500/30"></div>

        <div>
            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Full Name"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="name@company.com"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="Min. 6 characters"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Repeat password"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button id="sbRegisterBtn" type="submit"
            class="w-full mt-2 py-3 px-4 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm tracking-wide transition shadow-lg shadow-emerald-500/20 active:scale-[0.97]">
            {{ __('REGISTER') }}
        </button>

        <div class="text-center pt-1">
            <a class="text-xs text-slate-400 hover:text-emerald-400 transition" href="{{ route('login') }}">
                Already registered? <span class="text-emerald-400 font-semibold">Sign in →</span>
            </a>
        </div>
    </form>

    <script>
        document.getElementById('supabaseRegisterForm')?.addEventListener('submit', async (e) => {
            if (!window.supabaseClient) return;
            e.preventDefault();

            const btn = document.getElementById('sbRegisterBtn');
            const errBox = document.getElementById('sbRegError');
            const okBox = document.getElementById('sbRegSuccess');
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;

            errBox.classList.add('hidden');
            okBox.classList.add('hidden');

            if (password !== confirm) {
                errBox.textContent = 'Password confirmation does not match.';
                errBox.classList.remove('hidden');
                return;
            }

            btn.disabled = true;

            try {
                const { data, error } = await window.supabaseClient.auth.signUp({
                    email,
                    password,
                    options: { data: { name } },
                });
                if (error) throw new Error(error.message);

                if (data.session?.access_token) {
                    const res = await fetch("{{ route('auth.supabase.session') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ access_token: data.session.access_token, name }),
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.ok) {
                        throw new Error(payload.error || 'Failed to sync Supabase session.');
                    }
                    okBox.textContent = 'Account created via Supabase Auth! Redirecting...';
                    okBox.classList.remove('hidden');
                    window.location.href = payload.redirect || '/admin';
                } else {
                    okBox.textContent = 'Registered via Supabase Auth! Please check your email inbox to confirm before logging in.';
                    okBox.classList.remove('hidden');
                    btn.disabled = false;
                }
            } catch (err) {
                errBox.textContent = err.message;
                errBox.classList.remove('hidden');
                btn.disabled = false;
            }
        });
    </script>
</x-guest-layout>
