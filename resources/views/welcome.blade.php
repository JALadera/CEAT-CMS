{{-- Landing Page
The primary public entry point for CEAT.
Features a hero carousel, recent news, featured research, and a CTA section.
Themed with tangerine, white, and gray.
--}}
@extends('layouts.public')

@php
    use Illuminate\Support\Str;
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }

    .gradient-mesh {
        /* Tangerine tinted mesh background */
        background: linear-gradient(-45deg, rgba(255, 107, 0, 0.05), rgba(204, 82, 0, 0.05), rgba(255, 138, 51, 0.03));
        background-size: 400% 400%;
        animation: mesh 15s ease infinite;
    }

    @keyframes mesh {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .card-hover {
        @apply transition-all duration-500 hover:shadow-2xl hover:-translate-y-2;
    }

    .accent-line {
        @apply relative;
    }

    .accent-line::before {
        @apply absolute bottom-0 left-0 w-0 h-1 bg-gradient-to-r from-tangerine-400 to-tangerine-600 transition-all duration-500 group-hover:w-full;
        content: '';
    }
</style>

@section('content')

    <!-- Video Hero Section -->
    <section class="relative w-full bg-black" style="margin-top: 0; padding: 0;">
        <div
            style="position: relative; width: 100%; height: 700px; display: flex; align-items: center; justify-content: center;">
            <!-- Video Background -->
            <video autoplay muted loop playsinline controls
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; display: block;">
                <source src="{{ asset('videos/ceat-vid.mp4') }}" type="video/mp4">
                <p>Your browser doesn't support HTML5 video. Here is a <a href="{{ asset('videos/ceat-vid.mp4') }}">link to
                        the video</a> instead.</p>
            </video>

            <!-- Overlay Gradient -->
            <div
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0.3), transparent); z-index: 10;">
            </div>

            <!-- Content Overlay -->
            <div style="position: relative; z-index: 20; text-align: center; color: white;">
                <h1 style="font-size: 3.75rem; font-weight: 900; margin-bottom: 1rem;">Welcome to CEAT</h1>
                <p style="font-size: 1.5rem; color: rgba(255,255,255,0.9); margin: 0 auto; max-width: 42rem;">Center of
                    Excellence in Advanced Technology</p>
            </div>
        </div>
    </section>

    <!-- News & Events Section -->
    <section class="py-24 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
        {{-- Decorative Blob --}}
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-tangerine-500/5 rounded-full blur-3xl"></div>

        <!-- Dark background positioned left, extending 70% to right -->
        <div class="absolute left-0"
            style="background-color: rgba(0, 1, 4, 0.9); border-radius:0 30px 30px 0; width: 70%; height: 350px; top: 180px;">
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Title - Centered Full Width -->
            <div class="text-center mb-12">
                <h2 class="text-4xl sm:text-5xl font-black text-gray-900">
                    Recent News
                </h2>
            </div>
        </div>

        <!-- News Cards Section - Outside the centered container to align left -->
        <div class="relative z-10 pl-12 sm:pl-16 lg:pl-20 pt-8 pr-4 sm:pr-6 lg:pr-8">
            <div class="flex gap-8 items-start" style="width: 100%; max-width: none;">
                <!-- Recent News Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3" style="width: 75%; gap: 60px;">
                    @if($newsCards->isNotEmpty())
                        @foreach($newsCards->take(3) as $index => $news)
                            <a href="{{ route('view.news.show', $news) }}" class="group block h-full">
                                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100 hover:border-tangerine-200 flex flex-col"
                                    style="border-right: 4px solid #FF6B00; border-top-left-radius: 12px; border-top-right-radius: 12px; height: 280px; width: 260px;">
                                    <!-- Image Section -->
                                    @if($news->getFeaturedImageUrl())
                                        <div class="h-24 overflow-hidden relative bg-gray-900 flex items-center justify-center">
                                            <img src="{{ $news->getFeaturedImageUrl() }}" alt="{{ $news->title }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                    @else
                                        <div class="h-24 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                                            <div class="text-4xl text-white/30">◈</div>
                                        </div>
                                    @endif
                                    <!-- Content Section -->
                                    <div class="p-4 flex-grow flex flex-col">
                                        <div class="text-gray-600 text-sm font-semibold mb-2">
                                            {{ $news->published_at?->format('F d, Y') }}
                                        </div>
                                        <h4
                                            class="text-base font-bold text-gray-900 hover:text-tangerine-600 transition-colors line-clamp-2">
                                            {{ $news->title }}</h4>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center md:col-span-3">
                            <p class="text-gray-500 text-sm">Check back soon for latest updates</p>
                        </div>
                    @endif
                </div>

                <!-- Archived News Section (Right Gap) -->
                @if($archivedNews->isNotEmpty())
                    <div style="width: 25%; flex-shrink: 0; margin-top: -50px;">

                        <!-- Single Container -->
                        <div class="bg-gray-100 rounded-lg shadow-md overflow-hidden" style="border-top: 6px solid #FF6B00;">

                            @foreach($archivedNews as $index => $news)
                                <a href="{{ route('view.news.show', $news) }}" class="block group">

                                    <div class="p-6">
                                        <!-- Date -->
                                        <div class="text-orange-400 text-sm italic mb-3">
                                            {{ $news->published_at?->format('F d, Y') }}
                                        </div>

                                        <!-- Title -->
                                        <h5
                                            class="text-base font-bold text-gray-900 leading-snug group-hover:text-orange-600 transition-colors">
                                            {{ $news->title }}
                                        </h5>

                                        <!-- Read More -->
                                        <div class="mt-3 text-orange-500 text-sm font-semibold tracking-wide">
                                            READ MORE →
                                        </div>
                                    </div>

                                    <!-- Divider (except last item) -->
                                    @if(!$loop->last)
                                        <div class="border-t border-gray-300 mx-6"></div>
                                    @endif

                                </a>
                            @endforeach

                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center" style="margin-top: 1rem;">
                {{-- View All News CTA — swaps to tangerine when hovered --}}
                <a href="{{ route('view.news') }}"
                    class="inline-flex items-center px-8 py-3 font-bold rounded-xl transition-all duration-300"
                    style="background-color: transparent; border: 2px solid #000000; color: #000000; display: inline-flex; align-items: center;"
                    onmouseover="this.style.backgroundColor='#FF6B00'; this.style.borderColor='#FF6B00'; this.style.color='white';"
                    onmouseout="this.style.backgroundColor='transparent'; this.style.borderColor='#000000'; this.style.color='#000000';">
                    View All News →
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Research Carousel Section -->
    <section class="py-20 relative" style="background-color: #f9fafb; overflow: hidden;">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-widest mb-2" style="color: #f05a22;">Featured</p>
                    <h2 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight">Research Centers</h2>
                </div>
                <a href="{{ route('view.research.all') }}"
                    class="hidden sm:inline-flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        @if($allFeaturedResearch->isNotEmpty())

            {{-- Carousel outer wrapper (keeps nav buttons visible) --}}
            <div class="relative px-12 sm:px-16" id="rcWrapper">

                {{-- Track container --}}
                <div class="overflow-hidden" id="rcContainer">
                    <div class="flex" id="rcTrack"
                        style="gap: 20px; will-change: transform; transition: transform 0.5s cubic-bezier(0.25,0.46,0.45,0.94);">
                        @foreach($allFeaturedResearch as $index => $research)
                            <div class="rc-slide flex-shrink-0" data-index="{{ $index }}" data-slug="{{ $research->slug }}"
                                style="cursor: pointer; transition: opacity 0.4s ease, width 0.4s ease;">

                                {{-- Image card --}}
                                <div style="border-radius: 16px; overflow: hidden; aspect-ratio: 16/9; background: #111;">
                                    @if($research->featured_image)
                                        <img src="/storage/{{ $research->featured_image }}" alt="{{ $research->name }}"
                                            class="w-full h-full object-cover" style="transition: transform 0.6s ease;"
                                            onmouseover="this.style.transform='scale(1.04)'"
                                            onmouseout="this.style.transform='scale(1)'" loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center"
                                            style="background: linear-gradient(135deg, #f05a22, #cc4400 50%, #1a1a2e);">
                                            <div class="text-center text-white px-6">
                                                <div class="text-5xl mb-3">⚗️</div>
                                                <p class="font-bold text-lg leading-snug">{{ $research->name }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Caption --}}
                                <div class="rc-caption mt-4 flex items-start gap-3" style="transition: opacity 0.4s ease;">
                                    <div class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center mt-0.5"
                                        style="background: #fff3ee; border: 2px solid #f05a22;">
                                        <div class="w-2.5 h-2.5 rounded-full" style="background: #f05a22;"></div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm leading-snug"
                                            style="max-width: 280px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ $research->name }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $research->department?->name ?? 'Research Center' }} ·
                                            {{ $research->created_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Prev Button --}}
                <button id="rcPrev" aria-label="Previous" onclick="rcNav(-1)"
                    style="position:absolute; top: 33%; left: 4px; transform: translateY(-50%); width:44px; height:44px; border-radius:50%; background:white; border:1.5px solid #e5e7eb; box-shadow:0 4px 12px rgba(0,0,0,0.12); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; z-index:10;"
                    onmouseover="this.style.background='#f05a22';this.style.color='white';this.style.borderColor='#f05a22';"
                    onmouseout="this.style.background='white';this.style.color='inherit';this.style.borderColor='#e5e7eb';">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                {{-- Next Button --}}
                <button id="rcNext" aria-label="Next" onclick="rcNav(1)"
                    style="position:absolute; top: 33%; right: 4px; transform: translateY(-50%); width:44px; height:44px; border-radius:50%; background:white; border:1.5px solid #e5e7eb; box-shadow:0 4px 12px rgba(0,0,0,0.12); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; z-index:10;"
                    onmouseover="this.style.background='#f05a22';this.style.color='white';this.style.borderColor='#f05a22';"
                    onmouseout="this.style.background='white';this.style.color='inherit';this.style.borderColor='#e5e7eb';">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            {{-- Dot indicators --}}
            <div class="flex justify-center gap-2 mt-8" id="rcDots">
                @foreach($allFeaturedResearch as $index => $research)
                    <button onclick="rcGoTo({{ $index }})" class="rc-dot" aria-label="Slide {{ $index + 1 }}"
                        style="height:8px; border-radius:99px; border:none; cursor:pointer; transition:all 0.3s ease; {{ $index === 0 ? 'width:24px; background:#f05a22;' : 'width:8px; background:#d1d5db;' }}">
                    </button>
                @endforeach
            </div>

        @else
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4 text-3xl">⚗️</div>
                <p class="text-gray-400 font-medium">No featured research centers yet. Check back soon!</p>
            </div>
        @endif

        {{-- Mobile view-all --}}
        <div class="sm:hidden text-center mt-6">
            <a href="{{ route('view.research.all') }}" class="text-sm font-bold" style="color:#f05a22;">
                View All Research →
            </a>
        </div>
    </section>

    <script>
        (function () {
            var current = 0;
            var track = document.getElementById('rcTrack');
            var container = document.getElementById('rcContainer');
            var slides = document.querySelectorAll('.rc-slide');
            var dots = document.querySelectorAll('.rc-dot');
            var total = slides.length;
            if (!track || total === 0) return;

            var GAP = 20;

            function getWidths() {
                var cw = container.offsetWidth;
                var isMobile = window.innerWidth < 640;
                var isTablet = window.innerWidth < 1024;
                var activeRatio = isMobile ? 0.82 : (isTablet ? 0.60 : 0.54);
                var inactiveRatio = isMobile ? 0.36 : (isTablet ? 0.22 : 0.20);
                return {
                    active: Math.round(cw * activeRatio),
                    inactive: Math.round(cw * inactiveRatio),
                    cw: cw
                };
            }

            function update() {
                var w = getWidths();

                // Set widths + opacity
                slides.forEach(function (slide, i) {
                    var isActive = i === current;
                    slide.style.width = (isActive ? w.active : w.inactive) + 'px';
                    slide.style.opacity = isActive ? '1' : '0.6';
                    var cap = slide.querySelector('.rc-caption');
                    if (cap) cap.style.opacity = isActive ? '1' : '0.45';
                });

                // Compute translate so active card is centered
                var offsetBefore = 0;
                for (var j = 0; j < current; j++) {
                    offsetBefore += w.inactive + GAP;
                }
                var translate = w.cw / 2 - offsetBefore - w.active / 2;
                track.style.transform = 'translateX(' + translate + 'px)';

                // Dots
                dots.forEach(function (dot, i) {
                    dot.style.background = i === current ? '#f05a22' : '#d1d5db';
                    dot.style.width = i === current ? '24px' : '8px';
                });
            }

            window.rcGoTo = function (index) {
                current = ((index % total) + total) % total;
                update();
            };

            window.rcNav = function (dir) {
                rcGoTo(current + dir);
            };

            // Click slide: if active → navigate; if inactive → activate
            slides.forEach(function (slide) {
                slide.addEventListener('click', function () {
                    var idx = parseInt(slide.dataset.index);
                    if (idx === current) {
                        var slug = slide.dataset.slug;
                        if (slug) window.location.href = '/research/' + slug;
                    } else {
                        rcGoTo(idx);
                    }
                });
            });

            // Keyboard
            document.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft') rcNav(-1);
                if (e.key === 'ArrowRight') rcNav(1);
            });

            // Touch swipe
            var txStart = 0;
            if (container) {
                container.addEventListener('touchstart', function (e) { txStart = e.touches[0].clientX; }, { passive: true });
                container.addEventListener('touchend', function (e) {
                    var diff = txStart - e.changedTouches[0].clientX;
                    if (Math.abs(diff) > 50) rcNav(diff > 0 ? 1 : -1);
                }, { passive: true });
            }

            // Resize
            window.addEventListener('resize', update);

            // Init
            update();
        })();
    </script>








    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-r from-gray-800 via-gray-700 to-gray-900 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-tangerine-500/5 rounded-full blur-3xl"></div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-6 leading-tight">
                Begin Your Engineering Excellence Journey
            </h2>
            <p class="text-xl text-white/80 mb-10 max-w-2xl mx-auto">
                Join our community of innovators and become part of UPHSD DALTA's College of Engineering, Architecture, and
                Technology legacy.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                {{-- CTA Enroll button uses bold tangerine style --}}
                <a href="{{ route('register') }}"
                    style="padding: 14px 32px; background: #FF6B00; color: white; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-block; transition: all 0.3s ease; border: none; cursor: pointer; box-shadow: 0 5px 15px rgba(255, 107, 0, 0.2);"
                    onmouseover="this.style.background='#E55D00'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(255, 107, 0, 0.3)';"
                    onmouseout="this.style.background='#FF6B00'; this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(255, 107, 0, 0.2)';">
                    Enroll Now
                </a>
                <a href="{{ route('view.programs') }}"
                    class="px-8 py-4 bg-white/10 text-white font-bold rounded-xl hover:bg-white/30 hover:shadow-2xl hover:shadow-white/20 transition-all duration-300 border border-white/30 hover:border-white hover:scale-110">
                    Learn More
                </a>
            </div>
        </div>
    </section>

@endsection