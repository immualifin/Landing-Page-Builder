<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
    $heroSection = collect($landingPage->sections ?? [])->firstWhere('type', 'hero');
    $pageTitle = $heroSection['content']['headline'] ?? $landingPage->name;
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $heroSection['content']['subheadline'] ?? '' }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css'])

    {{-- Meta Pixel --}}
    @if($landingPage->meta_pixel_id)
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $landingPage->meta_pixel_id }}');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id={{ $landingPage->meta_pixel_id }}&ev=PageView&noscript=1" /></noscript>
    @endif

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .cta-button {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
        }

        .floating-cta {
            animation: pulse-glow 2s infinite;
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
            }

            50% {
                box-shadow: 0 8px 30px rgba(245, 158, 11, 0.6);
            }
        }
    </style>
</head>

<body class="bg-white antialiased">

    @foreach(($landingPage->sections ?? []) as $section)
    @php $content = $section['content'] ?? []; @endphp

    {{-- HERO --}}
    @if($section['type'] === 'hero')
    <section class="text-white py-16 px-4"
        style="background: linear-gradient(135deg, {{ $content['bg_color'] ?? '#667eea' }} 0%, {{ $content['bg_color'] ?? '#764ba2' }}cc 100%);">
        <div class="max-w-4xl mx-auto text-center">
            @if(!empty($content['image']))
            <div class="mb-8">
                <img src="{{ Storage::url($content['image']) }}" alt="{{ $content['headline'] ?? '' }}"
                    class="mx-auto max-h-[300px] object-contain rounded-2xl shadow-2xl">
            </div>
            @endif

            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-4">
                {{ $content['headline'] ?? '' }}
            </h1>

            @if(!empty($content['subheadline']))
            <p class="text-lg md:text-xl opacity-90 mb-8 max-w-2xl mx-auto">
                {{ $content['subheadline'] }}
            </p>
            @endif

            <a href="#order-form" class="cta-button inline-block text-white font-bold text-lg px-10 py-4 rounded-full">
                {{ $content['cta_text'] ?? $landingPage->cta_text }}
            </a>
        </div>
    </section>
    @endif

    {{-- TEXT BLOCK --}}
    @if($section['type'] === 'text')
    @php
    $sizeMap = ['sm' => 'text-sm', 'base' => 'text-base', 'lg' => 'text-lg', 'xl' => 'text-xl', '2xl' => 'text-2xl',
    '3xl' => 'text-3xl'];
    $weightMap = ['normal' => 'font-normal', 'medium' => 'font-medium', 'semibold' => 'font-semibold', 'bold' =>
    'font-bold'];
    $alignMap = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'];
    $sizeClass = $sizeMap[$content['font_size'] ?? 'base'] ?? 'text-base';
    $weightClass = $weightMap[$content['font_weight'] ?? 'normal'] ?? 'font-normal';
    $alignClass = $alignMap[$content['alignment'] ?? 'left'] ?? 'text-left';
    @endphp
    <section class="py-12 px-4" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }};">
        <div class="max-w-4xl mx-auto">
            <p class="{{ $sizeClass }} {{ $weightClass }} {{ $alignClass }} leading-relaxed whitespace-pre-line"
                style="color: {{ $content['text_color'] ?? '#374151' }};">{{ $content['text'] ?? '' }}</p>
        </div>
    </section>
    @endif

    {{-- IMAGE BLOCK --}}
    @if($section['type'] === 'image' && !empty($content['image']))
    @php
    $sizeMap = ['small' => 'max-w-[300px]', 'medium' => 'max-w-[500px]', 'large' => 'max-w-[700px]', 'full' =>
    'w-full'];
    $alignMap = ['left' => 'justify-start', 'center' => 'justify-center', 'right' => 'justify-end'];
    $roundedMap = ['none' => 'rounded-none', 'sm' => 'rounded-sm', 'md' => 'rounded-md', 'lg' => 'rounded-lg', 'xl' =>
    'rounded-xl', 'full' => 'rounded-full'];
    $imgSize = $sizeMap[$content['size'] ?? 'medium'] ?? 'max-w-[500px]';
    $imgAlign = $alignMap[$content['alignment'] ?? 'center'] ?? 'justify-center';
    $imgRounded = $roundedMap[$content['rounded'] ?? 'lg'] ?? 'rounded-lg';
    @endphp
    <section class="py-8 px-4" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }};">
        <div class="max-w-4xl mx-auto flex {{ $imgAlign }}">
            <figure class="{{ $imgSize }}">
                <img src="{{ Storage::url($content['image']) }}" alt="{{ $content['alt'] ?? '' }}"
                    class="w-full h-auto {{ $imgRounded }} shadow-sm">
                @if(!empty($content['caption']))
                <figcaption class="text-center text-sm text-gray-500 mt-2">{{ $content['caption'] }}</figcaption>
                @endif
            </figure>
        </div>
    </section>
    @endif

    {{-- TEXT + IMAGE --}}
    @if($section['type'] === 'text_image')
    <section class="py-16 px-4" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }};">
        <div class="max-w-4xl mx-auto">
            <div
                class="flex flex-col md:flex-row items-center gap-12 {{ ($content['image_position'] ?? 'right') === 'left' ? 'md:flex-row-reverse' : '' }}">
                <div class="{{ !empty($content['image']) ? 'md:w-1/2' : 'w-full text-center' }}">
                    @if(!empty($content['title']))
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">{{ $content['title'] }}</h2>
                    @endif
                    @if(!empty($content['text']))
                    <p class="text-gray-600 text-lg leading-relaxed">{{ $content['text'] }}</p>
                    @endif
                </div>
                @if(!empty($content['image']))
                <div class="md:w-1/2">
                    <img src="{{ Storage::url($content['image']) }}" alt="{{ $content['title'] ?? '' }}"
                        class="rounded-2xl shadow-lg w-full">
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- BENEFITS --}}
    @if($section['type'] === 'benefits' && !empty($content['items']))
    <section class="py-16 px-4" style="background-color: {{ $content['bg_color'] ?? '#f9fafb' }};">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-10 text-gray-800">{{ $content['title'] ??
                'Keunggulan' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($content['items'] as $benefit)
                @if(!empty($benefit))
                <div class="flex items-start gap-3 bg-white p-4 rounded-xl shadow-sm">
                    <span class="text-green-500 text-2xl flex-shrink-0">✓</span>
                    <span class="text-gray-700 text-lg">{{ $benefit }}</span>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- TESTIMONIALS --}}
    @if($section['type'] === 'testimonials' && !empty($content['items']))
    <section class="py-16 px-4" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }};">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-10 text-gray-800">{{ $content['title'] ??
                'Testimonial' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($content['items'] as $testimonial)
                <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm">
                    <p class="text-gray-600 italic mb-4">"{{ $testimonial['message'] ?? '' }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-indigo-600 font-bold text-sm">{{ strtoupper(substr($testimonial['name'] ??
                                '?', 0, 1)) }}</span>
                        </div>
                        <span class="font-semibold text-gray-800">{{ $testimonial['name'] ?? '' }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- PRICING --}}
    @if($section['type'] === 'pricing')
    <section class="py-16 px-4" style="background-color: {{ $content['bg_color'] ?? '#eef2ff' }};">
        <div class="max-w-md mx-auto text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ $content['label'] ?? 'Harga' }}</h2>
            <div class="mb-6">
                @if($landingPage->original_price)
                <span class="text-2xl text-gray-400 line-through">{{ $landingPage->formatted_original_price }}</span>
                @endif
                <span class="text-5xl font-extrabold text-indigo-600 block mt-2">{{ $landingPage->formatted_price
                    }}</span>
            </div>
            <a href="#order-form" class="cta-button inline-block text-white font-bold text-lg px-10 py-4 rounded-full">
                {{ $landingPage->cta_text }}
            </a>
        </div>
    </section>
    @endif

    {{-- FORM --}}
    @if($section['type'] === 'form')
    <section id="order-form" class="py-16 px-4" style="background-color: {{ $content['bg_color'] ?? '#f1f5f9' }};">
        <div class="max-w-xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-center mb-2 text-gray-800">{{ $content['title'] ??
                    $landingPage->cta_text }}</h2>
                <p class="text-center text-gray-500 mb-8">{{ $content['subtitle'] ?? 'Isi form di bawah' }}</p>

                @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    <ul class="list-disc pl-5 text-sm">@foreach ($errors->all() as $error)<li>{{ $error }}</li>
                        @endforeach</ul>
                </div>
                @endif

                <form action="{{ route('landing.order', $landingPage->slug) }}" method="POST" id="orderForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3"
                                placeholder="Nama lengkap Anda">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP / WhatsApp *</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3"
                                placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3"
                                placeholder="email@contoh.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                            <textarea name="customer_address" rows="3"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Alamat lengkap">{{ old('customer_address') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah *</label>
                            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                            <textarea name="notes" rows="2"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Opsional">{{ old('notes') }}</textarea>
                        </div>
                        <div class="bg-indigo-50 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-600">Total Harga</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ $landingPage->formatted_price }}</p>
                        </div>
                        <button type="submit"
                            class="cta-button floating-cta w-full text-white font-bold text-lg py-4 rounded-xl">
                            {{ $landingPage->cta_text }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    @endif

    {{-- CUSTOM HTML --}}
    @if($section['type'] === 'custom_html')
    <section class="py-8 px-4" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }};">
        <div class="max-w-4xl mx-auto">
            {!! $content['html_content'] ?? '' !!}
        </div>
    </section>
    @endif

    {{-- BUTTON --}}
    @if($section['type'] === 'button')
    @php
    $alignMap = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'];
    $roundedMap = ['none' => 'rounded-none', 'md' => 'rounded-md', 'lg' => 'rounded-lg', 'xl' => 'rounded-xl', 'full' =>
    'rounded-full'];
    $btnAlign = $alignMap[$content['alignment'] ?? 'center'] ?? 'text-center';
    $btnRounded = $roundedMap[$content['rounded'] ?? 'full'] ?? 'rounded-full';
    $pixelEvent = $content['pixel_event'] ?? '';
    $pixelCustom = $content['pixel_custom_event'] ?? '';
    $onclickJs = '';
    if ($pixelEvent === 'custom' && $pixelCustom) {
    $onclickJs = "if(typeof fbq!=='undefined'){fbq('trackCustom','".e($pixelCustom)."');}";
    } elseif ($pixelEvent) {
    $onclickJs = "if(typeof fbq!=='undefined'){fbq('track','".e($pixelEvent)."');}";
    }
    @endphp
    <section class="py-6 px-4" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }};">
        <div class="max-w-4xl mx-auto {{ $btnAlign }}">
            <a href="{{ $content['url'] ?? '#' }}" @if($onclickJs) onclick="{{ $onclickJs }}" @endif
                class="inline-block px-8 py-3 font-bold text-lg {{ $btnRounded }} shadow-md hover:shadow-lg transition-all duration-200 hover:opacity-90"
                style="background-color: {{ $content['btn_color'] ?? '#667eea' }}; color: {{ $content['text_color'] ?? '#ffffff' }};">
                {{ $content['text'] ?? 'Klik Di Sini' }}
            </a>
        </div>
    </section>
    @endif

    @endforeach

    {{-- Footer --}}
    @if($landingPage->footer_text)
    <footer class="bg-gray-900 text-gray-400 text-center py-6 px-4">
        <p class="text-sm">{{ $landingPage->footer_text }}</p>
    </footer>
    @endif

    {{-- Meta Pixel: Track Lead on form submit --}}
    @if($landingPage->meta_pixel_id)
    <script>
        const orderForm = document.getElementById('orderForm');
        if (orderForm) {
            orderForm.addEventListener('submit', function () {
                if (typeof fbq !== 'undefined') {
                    fbq('track', 'Lead', {
                        content_name: '{{ $landingPage->name }}',
                        value: {{ $landingPage-> price }
            },
                currency: 'IDR'
                });
            }
        });
    }
    </script>
    @endif

</body>

</html>