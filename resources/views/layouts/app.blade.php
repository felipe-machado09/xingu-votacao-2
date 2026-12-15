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
    <title>@yield('title', 'Melhores do Ano - Vale do Xingu')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo_icon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('logo_icon.ico') }}">
    <link rel="apple-touch-icon" href="{{ \App\Models\LandingPageSection::logoUrl() }}">
    @stack('head')
    @yield('meta')
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NMQC4WVT"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @yield('countdown')

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 sm:h-24">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        {{-- Fundo claro: logo preta --}}
                        <img
                            src="{{ \App\Models\LandingPageSection::lightLogoUrl() }}"
                            alt="Logomarca Melhores do Ano"
                            class="h-16 sm:h-20 w-auto object-contain"
                        >
                    </a>
                </div>
                <button type="button" aria-label="Abrir menu de navegação" aria-controls="app-mobile-menu" aria-expanded="false" onclick="this.setAttribute('aria-expanded', !document.getElementById('app-mobile-menu').classList.toggle('hidden'))" class="md:hidden flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <nav class="hidden md:flex items-center space-x-4">
                    @hasSection('header_nav')
                        @yield('header_nav')
                    @else
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-red-600 font-medium">Voltar ao início</a>
                        @if($regulationUrl = \App\Models\LandingPageSection::regulationUrl())
                            <a href="{{ $regulationUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-medium">
                                Regulamento
                            </a>
                        @endif
                    @endif
                </nav>
            </div>
        </div>
        <div id="app-mobile-menu" class="hidden md:hidden border-t border-gray-200 bg-white">
            <div class="px-4 py-3 space-y-2">
                @hasSection('header_nav_mobile')
                    @yield('header_nav_mobile')
                @else
                    <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-red-600 font-medium">Voltar ao início</a>
                    @if($regulationUrl = \App\Models\LandingPageSection::regulationUrl())
                        <a href="{{ $regulationUrl }}" target="_blank" rel="noopener" class="block py-2 text-center bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">Regulamento</a>
                    @endif
                @endif
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="py-8">
        @yield('content')
    </main>

    <footer class="bg-white mt-12 py-8 border-t">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            @if($regulationUrl = \App\Models\LandingPageSection::regulationUrl())
                <a href="{{ $regulationUrl }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 text-red-600 hover:text-red-700 font-semibold underline underline-offset-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Baixar regulamento (PDF)
                </a>
            @endif
            <p class="text-gray-600 text-sm">&copy; {{ date('Y') }} Melhores do Ano - Vale do Xingu. Todos os direitos reservados.</p>
        </div>
    </footer>

    @stack('scripts')
    @yield('scripts')
</body>
</html>
