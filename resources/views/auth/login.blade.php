<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-stone-800">Bem-vindo!</h2>
        <p class="font-medium text-stone-500">Acesse seu gerenciador de tarefas</p>
    </div>

    @if (session('error'))
        <div class="mb-4 rounded-r-xl border-l-4 border-[#e76f51] bg-[#fbe1da] p-4 text-sm font-bold text-[#9d4433]">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="ml-2 text-xs font-bold uppercase text-stone-400">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="mt-1 block w-full rounded-xl border-stone-200 bg-[#fbfaf6] py-3 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <label for="password" class="ml-2 text-xs font-bold uppercase text-stone-400">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="mt-1 block w-full rounded-xl border-stone-200 bg-[#fbfaf6] py-3 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-stone-300 text-teal-700 shadow-sm focus:ring-teal-500" name="remember">
                <span class="ms-2 text-sm font-medium text-stone-600">Lembrar-me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-teal-700 transition-colors hover:text-teal-900" href="{{ route('password.request') }}">Esqueceu a senha?</a>
            @endif
        </div>

        <div class="mt-10">
            <button type="submit" class="w-full rounded-xl bg-teal-700 py-4 text-sm font-bold text-white shadow-lg transition hover:bg-teal-800">Entrar no sistema</button>
        </div>

        @if (Route::has('register'))
            <div class="mt-8 border-t border-stone-100 pt-6 text-center">
                <p class="text-sm text-stone-500">Não tem uma conta?</p>
                <a href="{{ route('register') }}" class="mt-2 inline-block text-xs font-bold text-teal-700 hover:underline">Criar conta agora</a>
            </div>
        @endif
    </form>
</x-guest-layout>
