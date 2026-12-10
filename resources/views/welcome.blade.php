<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Task Manager | Dê caminho às suas ideias</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-[#f4efe5] text-[#18362f]">
        <nav class="absolute inset-x-0 top-0 z-50 px-5 py-5 sm:px-8">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 border-b border-white/20 pb-5">
                <a href="{{ url('/') }}" class="flex items-center gap-3 text-white">
                    <span class="grid h-10 w-10 place-items-center rounded-full border border-[#f2bd78] text-sm font-black">TM</span>
                    <span class="text-lg font-black">Task Manager</span>
                </a>

                <div class="flex items-center gap-5 text-sm">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-bold text-white underline decoration-[#f2bd78] underline-offset-8">Painel</a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold text-white hover:text-[#f2bd78]">Entrar</a>
                        <a href="{{ route('register') }}" class="border-b-2 border-[#f2bd78] px-1 py-2 font-black text-white hover:text-[#f2bd78]">Criar meu espaço</a>
                    @endauth
                </div>
            </div>
        </nav>

        <header class="relative isolate min-h-[660px] overflow-hidden bg-[#18362f] px-5 pb-16 pt-32 sm:px-8 lg:min-h-[720px]">
            <div class="absolute inset-0 opacity-20" aria-hidden="true" style="background-image: linear-gradient(rgba(255,255,255,.08) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.08) 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full border-[72px] border-[#e76f51]/20" aria-hidden="true"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.22fr_.78fr]">
                <div>
                    <p class="mb-5 text-sm font-black uppercase text-[#f2bd78]">Um lugar para o que ainda não saiu do papel</p>
                    <h1 class="max-w-4xl text-5xl font-black leading-[0.98] text-white sm:text-6xl lg:text-7xl">
                        Sua mente tem ideias.<br>
                        <span class="text-[#f2bd78]">Dê a elas um caminho.</span>
                    </h1>
                    <p class="mt-8 max-w-xl text-lg leading-8 text-[#dbe6df] sm:text-xl">
                        Tire cada compromisso da cabeça, descubra o que merece sua atenção agora e avance sem carregar peso invisível.
                    </p>
                    <div class="mt-9 flex flex-col gap-5 sm:flex-row sm:items-center">
                        <a href="{{ route('register') }}" class="inline-flex min-h-14 items-center justify-center bg-[#e76f51] px-8 text-base font-black text-white shadow-[8px_8px_0_#f2bd78] transition hover:translate-x-1 hover:translate-y-1 hover:shadow-[4px_4px_0_#f2bd78]">
                            Começar pelo primeiro passo
                        </a>
                        <a href="#features" class="text-sm font-black text-white underline decoration-[#f2bd78] decoration-2 underline-offset-8">Ver como funciona</a>
                    </div>
                </div>

                <div class="relative hidden border-l border-white/20 pl-8 lg:block" aria-label="Exemplo de organização de tarefa">
                    <p class="mb-5 text-xs font-black uppercase text-[#f2bd78]">Hoje</p>
                    <div class="border-y border-white/25 py-5">
                        <p class="text-sm text-[#bcd0c6]">Próximo passo</p>
                        <p class="mt-2 max-w-sm text-3xl font-black leading-tight text-white">Terminar a primeira versão</p>
                    </div>
                    <div class="grid grid-cols-2 gap-8 pt-6">
                        <div>
                            <p class="text-4xl font-black text-[#f2bd78]">03</p>
                            <p class="mt-1 text-sm text-[#dbe6df]">tarefas pequenas</p>
                        </div>
                        <div>
                            <p class="text-4xl font-black text-[#e76f51]">1</p>
                            <p class="mt-1 text-sm text-[#dbe6df]">prazo importante</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section id="features" class="border-b border-[#18362f]/15 px-5 py-20 sm:px-8 lg:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="grid gap-8 lg:grid-cols-[.7fr_1.3fr] lg:items-end">
                    <p class="text-xs font-black uppercase text-[#b8553d]">Como o projeto funciona</p>
                    <h2 class="max-w-3xl text-4xl font-black leading-tight text-[#18362f] sm:text-5xl">O seu dia cabe em uma página, não em uma lista infinita.</h2>
                </div>

                <div class="mt-14 border-t border-[#18362f]/20">
                    <article class="grid gap-4 border-b border-[#18362f]/20 py-8 md:grid-cols-[90px_1fr_1fr] md:items-start">
                        <p class="text-5xl font-black text-[#d8a34b]">01</p>
                        <h3 class="text-2xl font-black">Um espaço só seu</h3>
                        <p class="max-w-md leading-7 text-[#64736d]">Seu ritmo, suas tarefas e seus dados protegidos por acesso seguro e isolamento por usuário.</p>
                    </article>

                    <article class="grid gap-4 border-b border-[#18362f]/20 py-8 md:grid-cols-[90px_1fr_1fr] md:items-start">
                        <p class="text-5xl font-black text-[#e76f51]">02</p>
                        <h3 class="text-2xl font-black">Escolha o próximo passo</h3>
                        <p class="max-w-md leading-7 text-[#64736d]">Nem toda tarefa grita por prioridade. Você decide o que vem primeiro e mantém os prazos à vista.</p>
                    </article>

                    <article class="grid gap-4 border-b border-[#18362f]/20 py-8 md:grid-cols-[90px_1fr_1fr] md:items-start">
                        <p class="text-5xl font-black text-[#4d7668]">03</p>
                        <h3 class="text-2xl font-black">Veja o que já mudou</h3>
                        <p class="max-w-md leading-7 text-[#64736d]">Pôr em movimento é bom. Concluir é melhor. Cada tarefa pronta deixa de ocupar espaço na cabeça.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-[#e76f51] px-5 py-16 text-[#fffaf0] sm:px-8">
            <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <p class="text-sm font-black uppercase text-[#ffd7a8]">Sem grande promessa</p>
                    <h2 class="mt-3 max-w-3xl text-4xl font-black leading-tight sm:text-5xl">Que tal começar por uma coisa?</h2>
                    <p class="mt-5 max-w-xl text-lg text-[#fff1e8]">Não precisa organizar a vida inteira hoje. Só escolher o próximo passo.</p>
                </div>
                <a href="{{ route('register') }}" class="inline-flex min-h-14 items-center justify-center border-2 border-[#fffaf0] px-8 font-black transition hover:bg-[#fffaf0] hover:text-[#18362f]">
                    Criar meu espaço grátis
                </a>
            </div>
        </section>

        <footer class="bg-[#18362f] py-8 text-center text-sm text-[#bcd0c6]">
            &copy; {{ date('Y') }} Task Manager. Desenvolvido com Laravel e MySQL.
        </footer>
    </body>
</html>
