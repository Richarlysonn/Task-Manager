<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold text-teal-700 dark:text-teal-300">Conta</p>
            <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-slate-950 sm:text-3xl dark:text-white">Configurações</h2>
        </div>
    </x-slot>

    <div class="min-h-screen py-5 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:space-y-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-8">
                <div class="space-y-5 sm:space-y-8">
                    <section class="rounded-2xl border border-slate-200/60 bg-white p-5 shadow-sm sm:p-8 dark:border-slate-700/60 dark:bg-slate-800">
                        <h3 class="mb-5 text-lg font-bold text-slate-950 sm:text-xl dark:text-white">Informações do perfil</h3>
                        @include('profile.partials.update-profile-information-form')
                    </section>

                    <section class="rounded-2xl border border-slate-200/60 bg-white p-5 shadow-sm sm:p-8 dark:border-slate-700/60 dark:bg-slate-800">
                        <h3 class="mb-5 text-lg font-bold text-slate-950 sm:text-xl dark:text-white">Segurança da conta</h3>
                        @include('profile.partials.update-password-form')
                    </section>
                </div>

                <div class="space-y-5 sm:space-y-8">
                    <section class="rounded-2xl border border-teal-700/50 bg-teal-700 p-5 text-white shadow-sm sm:p-8">
                        <h3 class="mb-3 text-lg font-bold sm:text-xl">Sua conta</h3>
                        <p class="text-sm text-teal-100">Conta criada em</p>
                        <p class="mt-1 text-base font-semibold">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                    </section>

                    <section class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm sm:p-8 dark:border-rose-900/50 dark:bg-slate-800">
                        <h3 class="mb-3 text-lg font-bold text-rose-600 sm:text-xl dark:text-rose-400">Zona de perigo</h3>
                        <p class="mb-5 text-sm text-slate-500 dark:text-slate-400">Uma vez excluída, sua conta, tarefas e anexos serão removidos permanentemente.</p>
                        @include('profile.partials.delete-user-form')
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
