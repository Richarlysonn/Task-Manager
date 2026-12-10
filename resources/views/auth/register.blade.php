<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Crie sua Conta</h2>
        <p class="text-gray-500 font-medium">Comece a organizar sua agenda hoje</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="relative">
            <label for="name" class="text-xs font-bold uppercase text-gray-400 ml-2">Nome Completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Ex: João Silva"
                class="mt-1 block w-full rounded-xl border-stone-200 bg-[#fbfaf6] py-3 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-6 relative">
            <label for="email" class="text-xs font-bold uppercase text-gray-400 ml-2">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="seu@email.com"
                class="mt-1 block w-full rounded-xl border-stone-200 bg-[#fbfaf6] py-3 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6 relative">
            <label for="password" class="text-xs font-bold uppercase text-gray-400 ml-2">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="••••••••"
                class="mt-1 block w-full rounded-xl border-stone-200 bg-[#fbfaf6] py-3 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6 relative">
            <label for="password_confirmation" class="text-xs font-bold uppercase text-gray-400 ml-2">Confirmar Senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="••••••••"
                class="mt-1 block w-full rounded-xl border-stone-200 bg-[#fbfaf6] py-3 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-10">
            <button type="submit" class="w-full bg-[#e76f51] hover:bg-[#d65f43] text-white font-black py-4 rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105 active:scale-95 uppercase tracking-widest">
                Finalizar Cadastro
            </button>
        </div>

        <div class="mt-8 text-center border-t border-gray-100 pt-6">
            <p class="text-gray-500 text-sm">Já possui uma conta?</p>
            <a href="{{ route('login') }}" class="inline-block mt-2 text-teal-700 font-black hover:underline uppercase text-xs tracking-tighter">
                Fazer Login
            </a>
        </div>
    </form>
</x-guest-layout>
