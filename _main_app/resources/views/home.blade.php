@extends('layouts.app')

@section('title', 'Luxury Elite - Official Website')

@section('content')
    <style>
        html {
            scroll-behavior: smooth;
        }

        .reveal {
            opacity: 0;
            transform: translate3d(0, 24px, 0);
            transition: opacity .45s ease-out, transform .45s cubic-bezier(.2, .7, .2, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            html {
                scroll-behavior: auto;
            }
        }
    </style>
    <div class="min-h-screen bg-[#020612] text-white font-sans overflow-x-hidden">

        <!-- HERO SECTION -->
        <section class="relative min-h-[100svh] flex items-center pt-32 md:pt-20 px-6 md:px-12">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-0 left-[-5%] w-[55%] h-full bg-gradient-to-br from-blue-950/40 to-transparent transform skew-x-[-12deg] border-r border-blue-500/10">
                </div>
                <div
                    class="absolute top-[-10%] right-[-5%] w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[120px] animate-pulse">
                </div>
            </div>

            <div class="container mx-auto flex flex-col md:flex-row items-center relative z-10 w-full">
                <div class="w-full md:w-1/2 flex justify-center items-center relative h-[36vh] min-h-[220px] md:h-[80vh]">
                    <img src="{{ asset('images/logo-lx.png') }}" alt="LX Logo Background"
                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] opacity-10 blur-[8px] z-0 pointer-events-none select-none" />
                    <div class="z-10 reveal" id="lx-logo-reveal">
                        <div class="lx-logo-breathe">
                            <img src="{{ asset('images/logo-lx.png') }}" alt="LX Main Visual"
                                class="max-h-[400px] md:max-h-[600px] object-contain drop-shadow-[0_0_50px_rgba(6,182,212,0.3)]" />
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex flex-col items-start space-y-6 md:space-y-8 mt-8 md:mt-0 reveal">
                    <div class="space-y-3">
                        <h2 class="text-cyan-400 font-mono tracking-[0.5em] text-xs md:text-sm uppercase">
                            DELTA FORCE <span aria-hidden="true">&bull;</span> LUXURY ELITE
                        </h2>
                        <h1
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight text-white">
                            <span class="gold-shimmer italic">Precision is Our Luxury.</span>
                        </h1>
                        <p class="text-lg md:text-xl text-gray-300 font-light tracking-wide">
                            With Luxury Elite, We Rise.
                        </p>
                    </div>

                    <p
                        class="text-sm md:text-base text-gray-500 font-light max-w-xl leading-relaxed border-l-2 border-cyan-500/50 pl-4">
                        Di medan pertempuran, kemenangan bukan hanya tentang siapa yang paling kuat.
                        Tetapi tentang siapa yang mampu bergerak sebagai satu kesatuan.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="#pengurus"
                            class="group relative px-8 py-3.5 overflow-hidden rounded-sm bg-cyan-600 font-bold uppercase tracking-[0.2em] text-xs text-black transition-all inline-block shadow-lg shadow-cyan-600/30">
                            <span class="relative z-10">Meet The Management</span>
                            <div
                                class="absolute inset-0 bg-white translate-y-[100%] group-hover:translate-y-0 transition-transform duration-300">
                            </div>
                        </a>

                        <a href="{{ route('join.squad') }}"
                            class="px-8 py-3.5 border border-yellow-500/50 text-yellow-500 font-bold uppercase tracking-[0.2em] text-xs rounded-sm hover:bg-yellow-500/10 transition-all duration-300 flex items-center gap-2">
                            Join Squad
                            <span class="text-xs">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- PENGURUS SECTION -->
        @php
            $leader = [
                'nick' => 'IronFist`LX',
                'role' => 'Leader',
                'div' => 'COMMAND',
                'img' => '/images/Pengurus/Iron Fist.webp',
            ];
            $management = [
                [
                    'nick' => 'Ravenix`LX',
                    'role' => 'Social Media',
                    'div' => 'DIV SOCMED',
                    'img' => '/images/Pengurus/Ravenix.webp',
                ],
                [
                    'nick' => 'Lylith`LX',
                    'role' => 'Social Media',
                    'div' => 'DIV SOCMED',
                    'img' => '/images/Pengurus/Lylith.webp',
                ],
                [
                    'nick' => 'Cha`LX',
                    'role' => 'Social Media',
                    'div' => 'DIV SOCMED',
                    'img' => '/images/Pengurus/Cha.webp',
                ],
                [
                    'nick' => 'Rimuru`LX',
                    'role' => 'Recruitment',
                    'div' => 'DIV RECRUITMENT',
                    'img' => '/images/Pengurus/Rimuru.webp',
                ],
                [
                    'nick' => 'Xua`LX',
                    'role' => 'Recruitment',
                    'div' => 'DIV RECRUITMENT',
                    'img' => '/images/Pengurus/Xua.webp',
                ],
                [
                    'nick' => 'iRzell`LX',
                    'role' => 'Public Relation',
                    'div' => 'DIV PUBLIC RELATION',
                    'img' => '/images/Pengurus/iRzell.webp',
                ],
                [
                    'nick' => 'Tuff`LX',
                    'role' => 'Public Relation',
                    'div' => 'DIV PUBLIC RELATION',
                    'img' => '/images/Pengurus/Tuff.webp',
                ],
                [
                    'nick' => 'Kesi`LX',
                    'role' => 'Ladies Management',
                    'div' => 'DIV LADIES',
                    'img' => '/images/Pengurus/Kesi.webp',
                ],
                [
                    'nick' => 'ASBAK`LX',
                    'role' => 'Operation Management',
                    'div' => 'DIV OPERATION',
                    'img' => '/images/Pengurus/Asbak.webp',
                ],
                ['nick' => 'Asa`LX', 'role' => 'Penasihat', 'div' => 'ADVISORY', 'img' => '/images/Pengurus/Asa.webp'],
            ];
        @endphp

        <section id="pengurus" class="max-w-7xl mx-auto px-6 py-24 md:py-32 relative scroll-mt-20">
            <div
                class="absolute top-0 right-0 w-[500px] h-[500px] bg-cyan-500/5 rounded-full blur-[120px] -z-10 pointer-events-none">
            </div>

            <div class="mb-12 md:mb-16 text-center reveal">
                <p class="text-cyan-400 uppercase tracking-[0.6em] text-xs font-bold">
                    9 Divisi &bull; 1 Keluarga &bull; 1 Identitas
                </p>
                <h2 class="text-4xl md:text-7xl font-black mt-4 tracking-tighter uppercase italic text-white">
                    PENGURUS <span class="text-transparent" style="-webkit-text-stroke: 1px white; opacity: 0.5;">LUXURY
                        ELITE</span>
                </h2>
                <p class="text-gray-500 text-sm mt-4 max-w-2xl mx-auto font-light">
                    Di balik setiap langkah, strategi, dan kemenangan, ada orang-orang yang bekerja untuk menjaga LX tetap
                    solid, aktif, dan terus berkembang.
                </p>
            </div>

            <!-- LEADER CARD — sendirian di tengah pada desktop -->
            <div class="flex justify-center mb-8 md:mb-12 reveal">
                <div class="w-full max-w-sm md:max-w-md">
                    <div
                        class="group relative bg-white/5 border border-cyan-500/30 rounded-2xl overflow-hidden transition-all duration-500 hover:border-cyan-400/60 hover:shadow-[0_0_50px_rgba(6,182,212,0.2)]">
                        <div class="relative overflow-hidden aspect-[4/5]">
                            <img src="{{ asset($leader['img']) }}" alt="{{ $leader['nick'] }}"
                                class="w-full h-full object-cover object-top transition-transform duration-300 ease-out group-hover:scale-[1.02]"
                                loading="lazy" decoding="async" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-[#020612] via-[#020612]/20 to-transparent opacity-95">
                            </div>
                            <div class="absolute top-4 right-4">
                                <span
                                    class="bg-cyan-500/90 text-black text-[9px] px-3 py-1 rounded-full uppercase tracking-[0.2em] font-bold shadow-[0_0_15px_rgba(6,182,212,0.5)]">
                                    {{ $leader['div'] }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5 md:p-6 relative">
                            <div
                                class="absolute top-0 left-5 md:left-6 w-10 h-[2px] bg-cyan-500 transition-all duration-500 group-hover:w-24">
                            </div>
                            <p class="text-cyan-400 uppercase text-[10px] tracking-[0.3em] font-medium mb-1">
                                {{ $leader['role'] }}
                            </p>
                            <h3
                                class="text-2xl md:text-3xl font-black text-white tracking-tight group-hover:text-cyan-400 transition-colors duration-300">
                                {{ $leader['nick'] }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REST OF MANAGEMENT -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($management as $i => $member)
                    <div class="reveal">
                        <div
                            class="group relative bg-white/5 border border-white/10 rounded-2xl overflow-hidden transition-all duration-500 hover:border-cyan-400/50 hover:shadow-[0_0_40px_rgba(6,182,212,0.15)]">
                            <div class="relative overflow-hidden aspect-[4/5]">
                                <img src="{{ asset($member['img']) }}" alt="{{ $member['nick'] }}"
                                    class="w-full h-full object-cover object-top transition-transform duration-300 ease-out group-hover:scale-[1.02]"
                                    loading="lazy" decoding="async" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#020612] via-[#020612]/20 to-transparent opacity-95">
                                </div>
                                <div class="absolute top-4 right-4">
                                    <span
                                        class="bg-black/60 backdrop-blur-sm text-cyan-400 text-[9px] px-3 py-1 rounded-full uppercase tracking-[0.2em] font-bold border border-cyan-500/30">
                                        {{ $member['div'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5 relative">
                                <div
                                    class="absolute top-0 left-5 w-10 h-[2px] bg-cyan-500 transition-all duration-500 group-hover:w-20">
                                </div>
                                <p class="text-cyan-400 uppercase text-[10px] tracking-[0.3em] font-medium mb-1">
                                    {{ $member['role'] }}
                                </p>
                                <h3
                                    class="text-2xl font-black text-white tracking-tight group-hover:text-cyan-400 transition-colors duration-300">
                                    {{ $member['nick'] }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- PENCAPAIAN SECTION -->
        <section id="pencapaian" class="max-w-5xl mx-auto px-6 py-24 md:py-32 relative scroll-mt-20">
            <div class="mb-12 md:mb-16 text-center reveal">
                <p class="text-cyan-400 uppercase tracking-[0.6em] text-xs font-bold">Perjalanan</p>
                <h2 class="text-4xl md:text-6xl font-black mt-4 tracking-tighter uppercase italic text-white">
                    DARI TBX <span class="text-transparent" style="-webkit-text-stroke: 1px white; opacity: 0.5;">KE
                        LX</span>
                </h2>
            </div>

            <div class="relative pl-8 md:pl-12">
                <div
                    class="absolute left-2 md:left-3 top-0 bottom-0 w-[2px] bg-gradient-to-b from-cyan-500/60 via-yellow-500/40 to-transparent">
                </div>

                <div class="relative mb-12 reveal">
                    <div
                        class="absolute -left-[1.85rem] md:-left-[2.35rem] top-1 w-4 h-4 rounded-full bg-cyan-500 shadow-[0_0_15px_rgba(6,182,212,0.6)]">
                    </div>
                    <p class="text-cyan-400 text-xs uppercase tracking-[0.3em] font-bold mb-1">Era TBX</p>
                    <h3 class="text-2xl font-black text-white mb-2">TBX Fams</h3>
                    <p class="text-gray-500 text-sm font-light leading-relaxed max-w-lg">
                        Awal mula perjalanan komunitas. TBX membangun fondasi persaudaraan dan budaya kompetitif di Delta
                        Force.
                    </p>
                </div>

                <div class="relative mb-12 reveal">
                    <div
                        class="absolute -left-[1.85rem] md:-left-[2.35rem] top-1 w-4 h-4 rounded-full bg-yellow-500 shadow-[0_0_15px_rgba(234,179,8,0.6)]">
                    </div>
                    <p class="text-yellow-500 text-xs uppercase tracking-[0.3em] font-bold mb-1">Transformasi</p>
                    <h3 class="text-2xl font-black text-white mb-2">Luxury Elite (LX)</h3>
                    <p class="text-gray-500 text-sm font-light leading-relaxed max-w-lg">
                        Evolusi identitas. TBX bertransformasi menjadi Luxury Elite, membawa standar baru: Precision is Our
                        Luxury.
                    </p>
                </div>

                <div class="relative reveal">
                    <div
                        class="absolute -left-[1.85rem] md:-left-[2.35rem] top-1 w-4 h-4 rounded-full bg-white shadow-[0_0_20px_rgba(255,255,255,0.5)]">
                    </div>
                    <p class="text-white text-xs uppercase tracking-[0.3em] font-bold mb-1">Saat Ini</p>
                    <h3 class="text-2xl font-black text-white mb-2">REFORM &bull; New Era</h3>
                    <p class="text-gray-500 text-sm font-light leading-relaxed max-w-lg">
                        Luxury Elite memasuki era baru. Struktur pengurus direformasi, 9 divisi aktif, kemitraan dengan
                        Elite E-Sport di Delta Force Mobile. With Luxury Elite, We Rise.
                    </p>
                </div>
            </div>
        </section>

        <!-- PARTNERSHIP SECTION -->
        <section id="partnership" class="max-w-5xl mx-auto px-6 py-24 md:py-32 relative scroll-mt-20">
            <div class="mb-12 text-center reveal">
                <p class="text-cyan-400 uppercase tracking-[0.6em] text-xs font-bold">Sponsor &amp; Partnership</p>
                <h2 class="text-4xl md:text-6xl font-black mt-4 tracking-tighter uppercase italic text-white">
                    OUR <span class="text-transparent"
                        style="-webkit-text-stroke: 1px white; opacity: 0.5;">PARTNERS</span>
                </h2>
            </div>

            <div class="flex flex-col items-center gap-8">
                <div
                    class="group relative bg-white/5 border border-cyan-500/20 rounded-2xl px-12 py-10 text-center transition-all duration-500 hover:border-cyan-400/50 hover:shadow-[0_0_40px_rgba(6,182,212,0.15)] max-w-lg reveal">
                    <p class="text-cyan-400 text-[10px] uppercase tracking-[0.4em] font-bold mb-4">Current Partner</p>
                    <h3 class="text-3xl font-black text-white tracking-tight mb-2">ELITE E-SPORT</h3>
                    <p class="text-gray-500 text-sm font-light">Delta Force Mobile</p>
                    <p class="text-gray-600 text-xs mt-4 font-light max-w-sm mx-auto">
                        Kemitraan aktif dalam kompetisi Delta Force Mobile.
                    </p>
                </div>

                <div class="text-center max-w-md reveal">
                    <p class="text-gray-700 text-[10px] uppercase tracking-[0.3em] font-medium mb-2">Historical Context</p>
                    <p class="text-gray-600 text-xs font-light leading-relaxed">
                        Sebelumnya, ELITE bekerjasama dengan Alter Ego x Elite. Konteks historis ini terpisah dari kemitraan
                        saat ini.
                    </p>
                </div>
            </div>
        </section>

    </div>

    <script>
        (() => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.05,
                rootMargin: '0px 0px -24px 0px'
            });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        })();
    </script>
@endsection
