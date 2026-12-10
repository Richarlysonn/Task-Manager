<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-teal-700 dark:text-teal-300">Prazos e atualizações</p>
                <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-slate-950 sm:text-3xl dark:text-white">Notificações</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if(auth()->user()->unreadNotifications()->exists())
                    <form action="{{ route('notifications.read-all') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="h-10 rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">Marcar todas como lidas</button>
                    </form>
                @endif

                <div x-data="pushSubscriptionManager()" class="flex items-center gap-2">
                    <button
                        type="button"
                        x-show="supported && ! subscribed"
                        x-on:click="subscribe"
                        class="h-10 rounded-xl bg-teal-700 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 disabled:cursor-wait disabled:opacity-60"
                        x-bind:disabled="loading"
                    >
                        Ativar avisos no celular
                    </button>
                    <button
                        type="button"
                        x-show="supported && subscribed"
                        x-on:click="unsubscribe"
                        class="h-10 rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                        x-bind:disabled="loading"
                    >
                        Desativar avisos
                    </button>
                    <span x-show="! supported" class="text-sm text-slate-500 dark:text-slate-400">Este navegador não suporta avisos.</span>
                    <span x-text="message" class="text-sm font-semibold text-slate-600 dark:text-slate-300" role="status"></span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen py-5 sm:py-10">
        <div class="mx-auto max-w-4xl space-y-3 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($notifications as $notification)
                <article class="flex flex-col gap-4 rounded-2xl border px-5 py-4 shadow-sm sm:flex-row sm:items-center sm:justify-between {{ $notification->read_at ? 'border-slate-200/60 bg-white dark:border-slate-700/60 dark:bg-slate-800' : 'border-amber-300 bg-amber-50 dark:border-amber-900/50 dark:bg-amber-500/10' }}">
                    <div class="min-w-0">
                        <p class="break-words font-semibold text-slate-900 dark:text-white">{{ $notification->data['message'] }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                            <span>Prazo: {{ \Illuminate\Support\Carbon::parse($notification->data['due_date'])->format('d/m/Y') }}</span>
                            @php
                                $notificationPriority = $notification->data['priority'] ?? 'media';
                                $notificationPriorityClasses = match ($notificationPriority) {
                                    'alta' => 'bg-rose-500/10 text-rose-600 border border-rose-200 dark:text-rose-400 dark:border-rose-900/50',
                                    'baixa' => 'bg-slate-500/10 text-slate-600 border border-slate-200 dark:text-slate-400 dark:border-slate-700',
                                    default => 'bg-amber-500/10 text-amber-600 border border-amber-200 dark:text-amber-400 dark:border-amber-900/50',
                                };
                            @endphp
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $notificationPriorityClasses }}">
                                {{ ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'][$notificationPriority] ?? 'Média' }}
                            </span>
                            <span>{{ $notification->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <a href="{{ route('tasks.show', $notification->data['task_id']) }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-950">Abrir tarefa</a>
                        @unless($notification->read_at)
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Lida</button>
                            </form>
                        @endunless
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <p class="text-lg font-semibold text-slate-800">Você está em dia</p>
                    <p class="mt-2 text-slate-600">Avisos sobre prazos aparecerão aqui.</p>
                </div>
            @endforelse

            @if($notifications->hasPages())
                <div class="pt-4">{{ $notifications->links() }}</div>
            @endif
        </div>
    </div>

    <script>
        function pushSubscriptionManager() {
            return {
                supported: 'serviceWorker' in navigator && 'PushManager' in window,
                subscribed: false,
                loading: false,
                message: '',

                async init() {
                    if (!this.supported) {
                        return;
                    }

                    const registration = await navigator.serviceWorker.ready;
                    const subscription = await registration.pushManager.getSubscription();
                    this.subscribed = Boolean(subscription);
                },

                toApplicationServerKey(value) {
                    const padding = '='.repeat((4 - (value.length % 4)) % 4);
                    const base64 = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
                    const raw = window.atob(base64);
                    return Uint8Array.from([...raw].map((character) => character.charCodeAt(0)));
                },

                async subscribe() {
                    this.loading = true;
                    this.message = '';

                    try {
                        if (Notification.permission === 'denied') {
                            this.message = 'Permita avisos nas configurações do navegador.';
                            return;
                        }

                        const permission = await Notification.requestPermission();
                        if (permission !== 'granted') {
                            this.message = 'A ativação foi cancelada.';
                            return;
                        }

                        const registration = await navigator.serviceWorker.ready;
                        const publicKeyResponse = await fetch(@js(route('push-subscriptions.public-key')), {
                            headers: { 'Accept': 'application/json' },
                        });
                        const { publicKey } = await publicKeyResponse.json();

                        if (!publicKey) {
                            this.message = 'A configuração de avisos ainda não está pronta.';
                            return;
                        }

                        let subscription = await registration.pushManager.getSubscription();
                        if (!subscription) {
                            subscription = await registration.pushManager.subscribe({
                                userVisibleOnly: true,
                                applicationServerKey: this.toApplicationServerKey(publicKey),
                            });
                        }

                        const subscriptionJson = subscription.toJSON();
                        const response = await fetch(@js(route('push-subscriptions.store')), {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({
                                endpoint: subscription.endpoint,
                                keys: {
                                    p256dh: subscriptionJson.keys.p256dh,
                                    auth: subscriptionJson.keys.auth,
                                },
                                contentEncoding: (PushManager.supportedContentEncodings?.includes('aes128gcm') ? 'aes128gcm' : 'aesgcm'),
                            }),
                        });

                        if (!response.ok) {
                            throw new Error('Subscription rejected');
                        }

                        this.subscribed = true;
                        this.message = 'Avisos ativados neste navegador.';
                    } catch (error) {
                        this.message = 'Não foi possível ativar os avisos.';
                    } finally {
                        this.loading = false;
                    }
                },

                async unsubscribe() {
                    this.loading = true;
                    this.message = '';

                    try {
                        const registration = await navigator.serviceWorker.ready;
                        const subscription = await registration.pushManager.getSubscription();

                        if (subscription) {
                            await fetch(@js(route('push-subscriptions.destroy')), {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({ endpoint: subscription.endpoint }),
                            });
                            await subscription.unsubscribe();
                        }

                        this.subscribed = false;
                        this.message = 'Avisos desativados neste navegador.';
                    } catch (error) {
                        this.message = 'Não foi possível desativar os avisos.';
                    } finally {
                        this.loading = false;
                    }
                },
            };
        }
    </script>
</x-app-layout>