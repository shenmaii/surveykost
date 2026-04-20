<!DOCTYPE html>
<html lang="id">
    @php($page = $page ?? \App\Support\LandingPageContent::defaults())
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ data_get($page, 'meta.title', 'CekKos - Jasa Titip Survei Kos di Yogyakarta') }}</title>
        <meta name="description" content="{{ data_get($page, 'meta.description', 'CekKos bantu survey kos, kontrakan, pindahan, packing, dan bersih kos di Yogyakarta dengan tampilan rapi dan hasil cepat.') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="cek-body">

        <div class="bg-blur bg-blur-left" aria-hidden="true"></div>
        <div class="bg-blur bg-blur-right" aria-hidden="true"></div>

        <header class="cek-header">
            <div class="cek-container header-inner">
                <a class="brand" href="#top" aria-label="{{ data_get($page, 'brand.title') }} beranda">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 48 48" role="img" aria-label="CekKos">
                            <path d="M12 31c4.5-7.5 11-12 20-13.5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="33" cy="16" r="5" fill="currentColor"/>
                            <path d="M15 36h18" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="brand-copy">
                        <span class="brand-title">{{ data_get($page, 'brand.title') }}</span>
                        <span class="brand-sub">{{ data_get($page, 'brand.subtitle') }}</span>
                    </span>
                </a>
                <a class="btn btn-primary btn-small" href="{{ data_get($page, 'hero.primary_cta_url') }}" target="_blank" rel="noopener">{{ data_get($page, 'hero.primary_cta_label') }}</a>
            </div>
        </header>

        <main id="top">
            <section class="hero">
                <div class="cek-container hero-grid">
                    <div class="hero-copy">
                        <span class="eyebrow">{{ data_get($page, 'hero.eyebrow') }}</span>
                        <h1>{{ data_get($page, 'hero.title') }}</h1>
                        <p class="lead">{{ data_get($page, 'hero.lead') }}</p>
                        <div class="hero-actions">
                            <a class="btn btn-primary btn-hero pulse" href="{{ data_get($page, 'hero.primary_cta_url') }}" target="_blank" rel="noopener">{{ data_get($page, 'hero.primary_cta_label') }}</a>
                            <a class="btn btn-secondary btn-hero" href="{{ data_get($page, 'hero.secondary_cta_url') }}">{{ data_get($page, 'hero.secondary_cta_label') }}</a>
                        </div>
                        <div class="hero-stats">
                            @foreach (data_get($page, 'stats', []) as $stat)
                                <div class="stat-card reveal">
                                    <strong>{{ $stat['value'] }}</strong>
                                    <span>{{ $stat['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="hero-panel reveal">
                        <div class="panel-card">
                            <div class="panel-header">
                                <span class="panel-tag">{{ data_get($page, 'panel.tag') }}</span>
                                <span class="panel-live"><span></span>{{ data_get($page, 'panel.live_label') }}</span>
                            </div>
                            <div class="panel-list">
                                @foreach (data_get($page, 'panel.items', []) as $index => $item)
                                    <div class="panel-item">
                                        <span class="panel-icon">{{ $index + 1 }}</span>
                                        <div>
                                            <strong>{{ $item['title'] }}</strong>
                                            <p>{{ $item['description'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="panel-footer">
                                @foreach (data_get($page, 'panel.footer', []) as $item)
                                    <div>
                                        <strong>{{ $item['label'] }}</strong>
                                        <span>{{ $item['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="layanan" class="section section-soft">
                <div class="cek-container">
                    <div class="section-head">
                        <span class="section-eyebrow">Layanan utama</span>
                        <h2>Empat layanan inti yang paling sering dibutuhkan</h2>
                        <p>Formatnya ringkas, informatif, dan gampang dipilih sesuai kebutuhan kamu.</p>
                    </div>
                    <div class="service-grid">
                        @foreach (data_get($page, 'services', []) as $service)
                            <article class="service-card {{ $service['theme'] }} reveal">
                                <div class="service-card__head">
                                    <span class="service-index">{{ $service['index'] }}</span>
                                    <span class="service-tag">{{ $service['tag'] }}</span>
                                </div>
                                <div class="service-icon" aria-hidden="true">
                                    @if ($service['theme'] === 'service-blue')
                                        <svg viewBox="0 0 40 40" role="img" aria-label="Survey">
                                            <path d="M10 12h20v18H10z" fill="currentColor"/>
                                            <path d="M14 16h12M14 22h8" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @elseif ($service['theme'] === 'service-green')
                                        <svg viewBox="0 0 40 40" role="img" aria-label="Pindahan">
                                            <rect x="8" y="12" width="24" height="16" rx="3" fill="currentColor"/>
                                            <path d="M12 28h16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @elseif ($service['theme'] === 'service-violet')
                                        <svg viewBox="0 0 40 40" role="img" aria-label="Packing">
                                            <rect x="10" y="10" width="20" height="20" rx="4" fill="currentColor"/>
                                            <path d="M10 20h20" stroke="white" stroke-width="2"/>
                                            <path d="M20 10v20" stroke="white" stroke-width="2"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 40 40" role="img" aria-label="Bersih">
                                            <path d="M12 26l8-12 8 12" fill="currentColor"/>
                                            <path d="M8 30h24" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    @endif
                                </div>
                                <h3>{{ $service['title'] }}</h3>
                                <p class="service-copy">{{ $service['copy'] }}</p>
                                <ul class="service-list">
                                    @foreach ($service['bullets'] as $bullet)
                                        <li>{{ $bullet }}</li>
                                    @endforeach
                                </ul>
                                <a class="service-link" href="{{ $service['cta_url'] }}" target="_blank" rel="noopener">{{ $service['cta_label'] }} &rarr;</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="section" id="proses">
                <div class="cek-container split-layout">
                    <div class="split-copy">
                        <span class="section-eyebrow">{{ data_get($page, 'process.eyebrow') }}</span>
                        <h2>{{ data_get($page, 'process.title') }}</h2>
                        <p>{{ data_get($page, 'process.lead') }}</p>
                        <ul class="stack-list">
                            @foreach (data_get($page, 'process.points', []) as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="stack-cards">
                        @foreach (data_get($page, 'process.cards', []) as $card)
                            <div class="insight-card reveal">
                                <strong>{{ $card['title'] }}</strong>
                                <p>{{ $card['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="section section-soft" id="langkah">
                <div class="cek-container">
                    <div class="section-head">
                        <span class="section-eyebrow">Cara kerja</span>
                        <h2>3 langkah singkat dari chat sampai laporan</h2>
                        <p>Strukturnya sederhana, jadi kamu tahu apa yang terjadi di setiap tahap.</p>
                    </div>
                    <div class="steps-grid">
                        @foreach (data_get($page, 'steps', []) as $step)
                            <article class="step-card reveal">
                                <span class="step-number">{{ $step['number'] }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="section" id="bukti">
                <div class="cek-container trust-grid">
                    <div>
                        <div class="section-head section-head--left">
                            <span class="section-eyebrow">Bukti layanan</span>
                            <h2>Testimoni singkat dari pelanggan yang pernah pakai</h2>
                            <p>Bahasanya dibuat ringkas supaya langsung terasa manfaatnya.</p>
                        </div>
                        <div class="testimonial-grid">
                            @foreach (data_get($page, 'testimonials', []) as $testimonial)
                                <article class="testimonial-card reveal">
                                    <p>"{{ $testimonial['text'] }}"</p>
                                    <span>{{ $testimonial['name'] }}, {{ $testimonial['role'] }}</span>
                                </article>
                            @endforeach
                        </div>
                    </div>
                    <aside class="facts-card reveal">
                        <span class="section-eyebrow">Keunggulan</span>
                        <h3>Ringkas, responsif, dan tetap fokus ke hasil</h3>
                        <div class="fact-list">
                            @foreach (data_get($page, 'facts', []) as $fact)
                                <div class="fact-row">
                                    <strong>{{ $fact['title'] }}</strong>
                                    <span>{{ $fact['description'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </aside>
                </div>
            </section>

            <section class="section section-soft" id="faq">
                <div class="cek-container">
                    <div class="section-head">
                        <span class="section-eyebrow">FAQ</span>
                        <h2>Jawaban singkat sebelum kamu chat</h2>
                        <p>Kalau masih ragu, cek dulu poin yang paling sering ditanyakan.</p>
                    </div>
                    <div class="faq-grid">
                        @foreach (data_get($page, 'faq', []) as $faq)
                            <article class="faq-card reveal">
                                <h3>{{ $faq['question'] }}</h3>
                                <p>{{ $faq['answer'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="section closing">
                <div class="cek-container closing-card">
                    <div>
                        <span class="section-eyebrow section-eyebrow--light">{{ data_get($page, 'closing.eyebrow') }}</span>
                        <h2>{{ data_get($page, 'closing.title') }}</h2>
                        <p>{{ data_get($page, 'closing.lead') }}</p>
                    </div>
                    <div class="closing-actions">
                        <a class="btn btn-primary pulse" href="{{ data_get($page, 'closing.primary_url') }}" target="_blank" rel="noopener">{{ data_get($page, 'closing.primary_label') }}</a>
                        <a class="btn btn-light" href="{{ data_get($page, 'closing.secondary_url') }}">{{ data_get($page, 'closing.secondary_label') }}</a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="cek-footer">
            <div class="cek-container footer-grid">
                <div>
                    <p class="footer-brand">{{ data_get($page, 'footer.brand') }}</p>
                    <p>{{ data_get($page, 'footer.text') }}</p>
                </div>
                <div>
                    <p class="footer-title">{{ data_get($page, 'footer.contact_title') }}</p>
                    <p>WhatsApp: {{ data_get($page, 'footer.whatsapp') }}</p>
                    <p>Jam operasional: {{ data_get($page, 'footer.hours') }}</p>
                </div>
                <div>
                    <p class="footer-title">{{ data_get($page, 'footer.area_title') }}</p>
                    <p>{{ data_get($page, 'footer.area') }}</p>
                </div>
            </div>
        </footer>

        <a class="wa-float" href="{{ data_get($page, 'closing.primary_url') }}" target="_blank" rel="noopener">WhatsApp</a>
    </body>
</html>
