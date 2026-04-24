@php
    $statusMap = [
        'profile-updated' => 'Profil berhasil diperbarui.',
        'password-updated' => 'Password berhasil diperbarui.',
        'verification-link-sent' => 'Link verifikasi email berhasil dikirim.',
    ];

    $statusMessage = session('status');
    if (is_string($statusMessage) && array_key_exists($statusMessage, $statusMap)) {
        $statusMessage = $statusMap[$statusMessage];
    }

    $toasts = [];

    if (session('success')) {
        $toasts[] = ['type' => 'success', 'title' => 'Berhasil', 'message' => session('success')];
    }

    if (session('error')) {
        $toasts[] = ['type' => 'error', 'title' => 'Gagal', 'message' => session('error')];
    }

    if (session('warning')) {
        $toasts[] = ['type' => 'warning', 'title' => 'Perhatian', 'message' => session('warning')];
    }

    if (session('info')) {
        $toasts[] = ['type' => 'info', 'title' => 'Info', 'message' => session('info')];
    }

    if ($errors->any()) {
        $toasts[] = [
            'type' => 'error',
            'title' => 'Terjadi kesalahan',
            'messages' => $errors->all(),
            'delay' => 7000,
        ];
    }

    if ($statusMessage && !session('success') && !session('error') && !session('warning') && !session('info')) {
        $toasts[] = ['type' => 'success', 'title' => 'Berhasil', 'message' => $statusMessage];
    }

    $toastIcons = [
        'success' => '✓',
        'error' => '✕',
        'warning' => '!',
        'info' => 'i',
    ];
@endphp

@if (!empty($toasts))
    @once
        <style>
            .app-toast-container {
                position: fixed;
                top: 1rem;
                right: 1rem;
                z-index: 2000;
                width: min(92vw, 420px);
                display: flex;
                flex-direction: column;
                gap: .75rem;
                pointer-events: none;
            }

            .app-toast {
                --accent: #2563eb;
                background: #fff;
                border-left: 4px solid var(--accent);
                border-radius: 12px;
                box-shadow: 0 12px 30px rgba(15, 23, 42, .16);
                padding: .85rem .95rem .85rem .85rem;
                display: grid;
                grid-template-columns: 28px 1fr auto;
                gap: .65rem;
                align-items: start;
                opacity: 0;
                transform: translateY(-10px) scale(.98);
                transition: opacity .2s ease, transform .2s ease;
                pointer-events: auto;
                overflow: hidden;
            }

            .app-toast.is-show {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            .app-toast.is-hide {
                opacity: 0;
                transform: translateY(-8px) scale(.98);
            }

            .app-toast--success { --accent: #16a34a; }
            .app-toast--error { --accent: #dc2626; }
            .app-toast--warning { --accent: #d97706; }
            .app-toast--info { --accent: #2563eb; }

            .app-toast__icon {
                width: 28px;
                height: 28px;
                border-radius: 999px;
                background: color-mix(in srgb, var(--accent) 15%, white);
                color: var(--accent);
                display: grid;
                place-items: center;
                font-size: .9rem;
                font-weight: 700;
            }

            .app-toast__title {
                margin: .1rem 0 .2rem;
                font-size: .92rem;
                font-weight: 700;
                color: #111827;
            }

            .app-toast__message,
            .app-toast__list {
                margin: 0;
                font-size: .85rem;
                color: #4b5563;
                line-height: 1.35;
            }

            .app-toast__list {
                padding-left: 1rem;
            }

            .app-toast__close {
                border: 0;
                background: transparent;
                color: #9ca3af;
                font-size: 1.05rem;
                line-height: 1;
                padding: 0 .1rem;
                cursor: pointer;
            }

            .app-toast__close:hover {
                color: #374151;
            }

            .app-toast__progress {
                position: absolute;
                left: 0;
                bottom: 0;
                height: 3px;
                width: 100%;
                transform-origin: left;
                background: color-mix(in srgb, var(--accent) 65%, white);
                animation: appToastProgress var(--toast-delay, 5000ms) linear forwards;
                opacity: .7;
            }

            @keyframes appToastProgress {
                from { transform: scaleX(1); }
                to { transform: scaleX(0); }
            }

            @media (max-width: 576px) {
                .app-toast-container {
                    left: .75rem;
                    right: .75rem;
                    width: auto;
                }
            }
        </style>
    @endonce

    <div class="app-toast-container" aria-live="polite" aria-atomic="true">
        @foreach ($toasts as $toast)
            @php $delay = $toast['delay'] ?? 5000; @endphp
            <div class="app-toast app-toast--{{ $toast['type'] }}" data-toast data-delay="{{ $delay }}" style="--toast-delay: {{ $delay }}ms;">
                <div class="app-toast__icon">{{ $toastIcons[$toast['type']] ?? 'i' }}</div>

                <div>
                    <p class="app-toast__title">{{ $toast['title'] }}</p>

                    @if (!empty($toast['messages']))
                        <ul class="app-toast__list">
                            @foreach ($toast['messages'] as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="app-toast__message">{{ $toast['message'] }}</p>
                    @endif
                </div>

                <button type="button" class="app-toast__close" aria-label="Tutup" data-toast-close>&times;</button>
                <div class="app-toast__progress"></div>
            </div>
        @endforeach
    </div>

    @once
        <script>
            (() => {
                const hideToast = (toast) => {
                    if (!toast || toast.dataset.hidden === '1') return;

                    toast.dataset.hidden = '1';
                    toast.classList.add('is-hide');

                    window.setTimeout(() => {
                        toast.remove();
                    }, 220);
                };

                document.querySelectorAll('[data-toast]').forEach((toast) => {
                    requestAnimationFrame(() => toast.classList.add('is-show'));

                    const delay = Number(toast.dataset.delay || 5000);
                    const closeBtn = toast.querySelector('[data-toast-close]');

                    const timer = window.setTimeout(() => hideToast(toast), delay);

                    closeBtn?.addEventListener('click', () => {
                        window.clearTimeout(timer);
                        hideToast(toast);
                    });
                });
            })();
        </script>
    @endonce
@endif
