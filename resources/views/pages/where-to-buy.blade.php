@extends('layouts.public')

@php
    // Shared by the all-cities page and /lahore-dealers, which passes these in.
    $isLahorePage = $isLahorePage ?? false;
    $pageHeading = $isLahorePage ? 'Lahore Dealers' : 'Where to Buy';
    $pageIntro = $isLahorePage
        ? 'Lahore Fan products are available at authorised dealers across Lahore. Use the map to find the outlet nearest you, or allow location access to see the closest one.'
        : 'Lahore Fan products are available at authorised dealers across Pakistan. Use the map to find the outlet nearest you, or allow location access to jump straight to your city.';
@endphp

@if ($isLahorePage)
    @section('title', 'Lahore Dealers | Lahore Fan Outlets in Lahore')
    @section('description', 'Find authorised Lahore Fan dealers and outlets in Lahore. Locate the shop nearest you on the map.')
    @section('keywords', 'Lahore Fan, Lahore dealers, outlets, Lahore, ceiling fans, pedestal fans, where to buy')
    @section('og_title', 'Lahore Dealers | Lahore Fan')
@else
    @section('title', 'Where to Buy | Pakistan\'s Number One Fans Manufacturer in Lahore')
    @section('description', 'Find authorised Lahore Fan dealers and outlets across Pakistan — Lahore, Karachi, Faisalabad, Gujranwala, Peshawar and more. Locate the shop nearest you on the map.')
    @section('keywords', 'Lahore Fan, where to buy, dealers, outlets, Pakistan, Lahore, Karachi, Gujranwala, Faisalabad, ceiling fans, pedestal fans')
    @section('og_title', 'Where to Buy | Lahore Fan')
@endif

@section('content')
    {{-- Page banner: solid dark on mobile, banner photo (with overlay) on desktop --}}
    <section class="page-banner relative">
        <div class="hidden lg:absolute lg:inset-0 lg:block lg:bg-black/40"></div>
        <div class="lf-container relative py-10 text-center lg:py-24">
            <h1 class="text-2xl font-bold capitalize text-white lg:text-4xl">{{ $pageHeading }}</h1>
            <nav class="mt-2 text-sm font-semibold" aria-label="Breadcrumb">
                <a href="{{ config('brand.site_url') }}" class="text-white hover:text-accent">Home</a>
                <span class="px-2 text-white/70">&rsaquo;</span>
                <span class="text-accent">{{ $pageHeading }}</span>
            </nav>
        </div>
    </section>

    <div id="where-to-buy" class="lf-container pt-10 pb-4 lg:pt-14 lg:pb-8">
        {{-- Intro --}}
        <div class="mb-5 text-center">
            <p class="mx-auto max-w-2xl text-body">
                {{ $pageIntro }}
            </p>
        </div>

        {{-- Location button: pinned to the top of the screen on mobile while the
             store list scrolls (a direct child of the tall container so the
             sticky range spans the whole list); normal flow on desktop. --}}
        <div class="sticky top-0 z-40 -mx-4 mb-8 border-b border-line bg-white px-4 py-3 sm:-mx-[15px] sm:px-[15px] lg:static lg:z-auto lg:mx-0 lg:border-0 lg:bg-transparent lg:px-0 lg:py-0">
            <div class="flex justify-center">
                <button id="get-location-btn" type="button" class="lf-btn">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Get my location</span>
                </button>
            </div>
        </div>

        @if (empty($cities))
            <p class="rounded border border-line bg-gray-50 p-8 text-center text-body">
                Our dealer list is being updated. Please check back soon or contact us at
                <a href="tel:{{ config('brand.phone.tel') }}" class="font-semibold text-brand">{{ config('brand.phone.display') }}</a>.
            </p>
        @else
            <div class="flex flex-col gap-6 lg:flex-row">
                {{-- Store cards --}}
                <div id="stores-container" class="w-full space-y-3 lg:max-h-[80vh] lg:w-1/2 lg:overflow-y-auto lg:pr-3">
                    @foreach ($cities as $city)
                        <details class="city-group" name="dealer-city" data-city-id="{{ $city['id'] }}" @if ($isLahorePage && $loop->first) open @endif
                                 data-lat="{{ $city['lat'] }}" data-lng="{{ $city['lng'] }}" data-zoom="{{ $city['zoom'] }}">
                            <summary class="city-header">
                                <h2>{{ $city['name'] }}</h2>
                                <span class="city-toggle-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="city-stores space-y-3">
                                @foreach ($city['stores'] as $store)
                                    @php $featured = ! empty($store['is_featured']); @endphp
                                    <article @class([
                                                'store-card cursor-pointer rounded-lg border px-4 py-3 leading-snug transition-all duration-300 hover:-translate-y-0.5 hover:shadow-card',
                                                'border-line bg-gray-50' => ! $featured,
                                                'store-card--featured' => $featured,
                                             ])
                                             data-store-id="{{ $store['id'] }}" data-lat="{{ $store['lat'] }}" data-lng="{{ $store['lng'] }}">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="text-[15px] font-bold text-ink">{{ $store['name'] }}</h3>
                                            @if ($featured)
                                                <span class="store-card__star shrink-0 rounded-full bg-brand px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide text-white"
                                                      title="Featured dealer">
                                                    <span aria-hidden="true">&#9733;</span> Featured
                                                </span>
                                            @endif
                                        </div>
                                        @if (!empty($store['owner_name']))
                                            <p class="mt-0.5 text-body">Owner: {{ $store['owner_name'] }}</p>
                                        @endif
                                        <p class="mt-0.5 text-body">{{ $store['address'] }}</p>
                                        @php
                                            // Some dealers publish two numbers; show whichever exist.
                                            $numbers = array_filter([$store['phone'] ?? null, $store['phone_two'] ?? null]);
                                        @endphp
                                        @if ($numbers)
                                            <p class="mt-0.5 font-medium text-brand">Phone: {{ implode(' / ', $numbers) }}</p>
                                        @endif
                                        @if (!empty($store['google_maps_url']))
                                            <a href="{{ $store['google_maps_url'] }}" target="_blank" rel="noopener"
                                               class="mt-1.5 inline-flex items-center gap-1 font-semibold text-ink hover:text-accent"
                                               onclick="event.stopPropagation();">
                                                {{-- <span aria-hidden="true">&#128205;</span> --}}
                                                Open in Google Maps <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>

                {{-- Map: pinned to the bottom of the screen on mobile while the
                     list scrolls (sticky within the list+map wrapper); unchanged
                     sticky side panel on desktop. --}}
                <div class="sticky bottom-2 z-30 w-full rounded-xl bg-white p-1.5 shadow-[0_2px_14px_rgba(0,0,0,0.2)] lg:static lg:z-auto lg:w-1/2 lg:rounded-none lg:bg-transparent lg:p-0 lg:shadow-none">
                    <div id="map" class="h-[30vh] w-full overflow-hidden rounded-lg border border-line lg:sticky lg:top-[110px] lg:h-[80vh] lg:rounded-none"></div>
                </div>
            </div>
        @endif
    </div>

    {{-- Data payload for the map script --}}
    <script type="application/json" id="wtb-data">@json($cities)</script>
@endsection

@push('scripts')
    @vite('resources/js/where-to-buy.js')
@endpush
