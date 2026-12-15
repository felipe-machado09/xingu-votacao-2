<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-NMQC4WVT');</script>
    <!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrições abertas — Melhores do Ano {{ \App\Models\LandingPageSection::campaignYear() }} | Vale do Xingu</title>

    <meta name="description" content="Cadastre sua empresa de graça e participe da votação popular da Vale do Xingu. Inscrições abertas para os Melhores do Ano {{ \App\Models\LandingPageSection::campaignYear() }}.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://melhores.valedoxingu.com.br">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://melhores.valedoxingu.com.br">
    <meta property="og:title" content="Inscrições abertas — Melhores do Ano {{ \App\Models\LandingPageSection::campaignYear() }}">
    <meta property="og:description" content="Cadastre sua empresa de graça e participe da votação popular da Vale do Xingu.">
    <meta property="og:image" content="{{ \App\Models\LandingPageSection::logoUrl() }}">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="Melhores do Ano - Vale do Xingu">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Inscrições abertas — Melhores do Ano {{ \App\Models\LandingPageSection::campaignYear() }}">
    <meta name="twitter:description" content="Cadastre sua empresa de graça e participe da votação popular da Vale do Xingu.">
    <meta name="twitter:image" content="{{ \App\Models\LandingPageSection::logoUrl() }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('logo_icon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('logo_icon.ico') }}">
    <link rel="apple-touch-icon" href="{{ \App\Models\LandingPageSection::logoUrl() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg: #141414;
            --panel: #1c1c1c;
            --gold: #f5c518;
            --gold-hover: #ffd84d;
            --muted: #a3a3a3;
        }
        body {
            background: var(--bg);
            color: #fff;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.94); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out; }
        .animate-slide-up { animation: slideUp 0.8s ease-out; }
        .animate-slide-up-delay { animation: slideUp 0.8s ease-out 0.12s both; }
        .animate-slide-up-delay-2 { animation: slideUp 0.8s ease-out 0.24s both; }
        .animate-scale-in { animation: scaleIn 0.9s ease-out; }
        .countdown-box {
            background: #2a2a2a;
            border-radius: 0.75rem;
            min-width: 4.25rem;
        }
        @media (min-width: 640px) {
            .countdown-box { min-width: 5.5rem; }
        }
        .cta-gold {
            background: var(--gold);
            color: #111;
        }
        .cta-gold:hover {
            background: var(--gold-hover);
        }
        .sponsor-card {
            background: #fff;
            border-radius: 0.75rem;
        }
        .scroll-fade {
            opacity: 0;
            transform: translateY(24px);
            transition: all 0.7s ease-out;
        }
        .scroll-fade.animated {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NMQC4WVT"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

    <main class="min-h-screen flex flex-col">
        <section class="flex-1 flex flex-col items-center justify-center px-4 sm:px-6 pt-10 sm:pt-14 pb-12 sm:pb-16">
            <div class="w-full max-w-3xl mx-auto text-center">
                <div class="mb-8 sm:mb-10 animate-scale-in">
                    <img
                        src="{{ \App\Models\LandingPageSection::logoUrl() }}"
                        alt="Logomarca Melhores do Ano"
                        class="h-40 sm:h-52 md:h-60 mx-auto drop-shadow-2xl"
                    >
                </div>

                <div class="mb-8 sm:mb-10 animate-fade-in">
                    <p class="text-sm sm:text-base font-medium text-white/90 mb-4">
                        Inscrições encerram em:
                    </p>
                    <div id="countdown" class="inline-flex items-stretch justify-center gap-2 sm:gap-3">
                        <div class="countdown-box px-3 py-3 sm:px-4 sm:py-4">
                            <div id="days" class="text-2xl sm:text-4xl font-bold tabular-nums leading-none">00</div>
                            <div class="text-[10px] sm:text-xs text-white/70 mt-2">Dias</div>
                        </div>
                        <div class="countdown-box px-3 py-3 sm:px-4 sm:py-4">
                            <div id="hours" class="text-2xl sm:text-4xl font-bold tabular-nums leading-none">00</div>
                            <div class="text-[10px] sm:text-xs text-white/70 mt-2">Horas</div>
                        </div>
                        <div class="countdown-box px-3 py-3 sm:px-4 sm:py-4">
                            <div id="minutes" class="text-2xl sm:text-4xl font-bold tabular-nums leading-none">00</div>
                            <div class="text-[10px] sm:text-xs text-white/70 mt-2">Minutos</div>
                        </div>
                        <div class="countdown-box px-3 py-3 sm:px-4 sm:py-4">
                            <div id="seconds" class="text-2xl sm:text-4xl font-bold tabular-nums leading-none">00</div>
                            <div class="text-[10px] sm:text-xs text-white/70 mt-2">Segundos</div>
                        </div>
                    </div>
                </div>

                <h1 class="text-2xl sm:text-4xl md:text-[2.75rem] font-extrabold text-white mb-4 sm:mb-5 leading-tight animate-slide-up">
                    Inscrições abertas para os Melhores do Ano {{ \App\Models\LandingPageSection::campaignYear() }}
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-[color:var(--muted)] mb-8 sm:mb-10 max-w-xl mx-auto leading-relaxed animate-slide-up-delay">
                    Cadastre sua empresa de graça e participe da votação popular da Vale do Xingu.
                </p>

                <div class="animate-slide-up-delay-2">
                    <a
                        href="{{ route('company.register') }}"
                        class="cta-gold inline-flex items-center justify-center w-full sm:w-auto min-w-[280px] px-10 py-4 sm:py-5 rounded-xl text-lg sm:text-xl font-bold transition-all duration-300 transform hover:scale-[1.03] shadow-lg shadow-yellow-500/20"
                    >
                        Inscreva-se aqui
                    </a>
                </div>
            </div>
        </section>

        <section class="px-4 sm:px-6 pb-14 sm:pb-20">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-bold text-center mb-8 sm:mb-10 scroll-fade">
                    {{ $sections['sponsors']->title ?? 'Patrocinadores' }}
                </h2>
                @php
                    $displaySponsors = collect();
                    if ($sponsors->count() > 0) {
                        while ($displaySponsors->count() < 6) {
                            foreach ($sponsors as $sponsor) {
                                $displaySponsors->push($sponsor);
                                if ($displaySponsors->count() >= 6) break;
                            }
                        }
                    }
                @endphp
                <div class="{{ $displaySponsors->isEmpty() ? 'flex flex-wrap justify-center gap-4 sm:gap-6' : 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-6 items-center justify-items-center' }}">
                    @forelse($displaySponsors as $index => $sponsor)
                    <div class="sponsor-card p-4 w-full max-w-[140px] aspect-square flex items-center justify-center scroll-fade" style="transition-delay: {{ $index * 60 }}ms">
                        @if($sponsor->logo_path)
                        <a href="{{ $sponsor->website }}" target="_blank" rel="noopener noreferrer" class="block w-full h-full flex items-center justify-center">
                            <img src="{{ asset('storage/' . $sponsor->logo_path) }}" alt="{{ $sponsor->name }}" class="max-w-full max-h-20 object-contain">
                        </a>
                        @else
                        <span class="text-gray-500 text-xs text-center">{{ $sponsor->name }}</span>
                        @endif
                    </div>
                    @empty
                    @for($i = 0; $i < 3; $i++)
                    <div class="sponsor-card p-4 w-[120px] sm:w-[140px] aspect-square flex items-center justify-center border border-dashed border-gray-300 scroll-fade">
                        <span class="text-gray-400 text-xs">Logo</span>
                    </div>
                    @endfor
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10 px-4 sm:px-6 py-10">
        <div class="max-w-5xl mx-auto text-center space-y-4">
            <p class="text-sm text-white/60">
                &copy; {{ date('Y') }} Melhores do Ano - Vale do Xingu. Todos os direitos reservados.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4 text-sm text-white/50">
                <span>{{ $sections['footer']->metadata['company_name'] ?? 'Rede de Rádio e Televisão Vale do Xingu LTDA' }}</span>
                <span class="hidden sm:inline">·</span>
                <span>CNPJ: {{ $sections['footer']->metadata['cnpj'] ?? '22.918.262/0001-72' }}</span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4 text-sm">
                <a href="{{ $sections['footer']->metadata['terms_url'] ?? '#' }}" target="_blank" class="text-white/50 hover:text-[color:var(--gold)] transition-colors">Termos / Privacidade</a>
                @if($regulationUrl = \App\Models\LandingPageSection::regulationUrl())
                    <a href="{{ $regulationUrl }}" target="_blank" rel="noopener" class="text-white/50 hover:text-[color:var(--gold)] transition-colors">Regulamento</a>
                @endif
                <a href="{{ $sections['footer']->metadata['lgpd_url'] ?? '#' }}" target="_blank" class="text-white/50 hover:text-[color:var(--gold)] transition-colors">LGPD</a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ $sections['footer']->metadata['facebook_url'] ?? '#' }}" target="_blank" class="opacity-70 hover:opacity-100 transition-opacity" aria-label="Facebook">
                    <img src="{{ asset('files/Melhores do ano 2025 - Facebook.webp') }}" alt="" class="w-6 h-6 brightness-0 invert">
                </a>
                <a href="{{ $sections['footer']->metadata['instagram_url'] ?? '#' }}" target="_blank" class="opacity-70 hover:opacity-100 transition-opacity" aria-label="Instagram">
                    <img src="{{ asset('files/Melhores do ano 2025 - Instagram.webp') }}" alt="" class="w-6 h-6 brightness-0 invert">
                </a>
                <a href="{{ $sections['footer']->metadata['youtube_url'] ?? '#' }}" target="_blank" class="opacity-70 hover:opacity-100 transition-opacity" aria-label="YouTube">
                    <img src="{{ asset('files/Melhores do ano 2025 - youtube.webp') }}" alt="" class="w-6 h-6 brightness-0 invert">
                </a>
                <a href="{{ $sections['footer']->metadata['tiktok_url'] ?? '#' }}" target="_blank" class="opacity-70 hover:opacity-100 transition-opacity" aria-label="TikTok">
                    <img src="{{ asset('files/Melhores do ano 2025 - TikTok.webp') }}" alt="" class="w-6 h-6 brightness-0 invert">
                </a>
                <a href="{{ $sections['footer']->metadata['whatsapp_url'] ?? '#' }}" target="_blank" class="opacity-70 hover:opacity-100 transition-opacity" aria-label="WhatsApp">
                    <img src="{{ asset('files/Melhores do ano 2025 - whatsapp.webp') }}" alt="" class="w-6 h-6 brightness-0 invert">
                </a>
            </div>
            <p class="text-sm text-white/40 pt-2">
                melhores.valedoxingu.com.br
            </p>
        </div>
    </footer>

    <script>
        function updateCountdown() {
            const endDate = new Date('{{ $registrationEndDate }}').getTime();
            const now = new Date().getTime();
            const distance = endDate - now;
            const countdown = document.getElementById('countdown');

            if (distance < 0) {
                countdown.innerHTML = '<span class="text-lg sm:text-2xl font-bold text-white">Inscrições encerradas</span>';
                return;
            }

            document.getElementById('days').textContent = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
            document.getElementById('hours').textContent = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
            document.getElementById('minutes').textContent = String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
            document.getElementById('seconds').textContent = String(Math.floor((distance % (1000 * 60)) / 1000)).padStart(2, '0');
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);

        function animateOnScroll() {
            document.querySelectorAll('.scroll-fade').forEach(element => {
                if (element.getBoundingClientRect().top < window.innerHeight - 80) {
                    element.classList.add('animated');
                }
            });
        }

        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
        animateOnScroll();

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '✅ Sucesso!',
                html: `<p style="font-size: 16px; color: #374151;">{{ session('success') }}</p>`,
                confirmButtonText: 'Entendi',
                confirmButtonColor: '#f5c518'
            });
        @endif
    </script>
</body>
</html>
