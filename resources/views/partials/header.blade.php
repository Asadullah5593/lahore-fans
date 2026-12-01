{{-- Header mirroring the live lahorefan.com chrome. Included inside
     layouts/public.blade.php, which already provides <head> and @vite.
     Every outbound link comes from config/brand.php. --}}
@php
    $brandNav = collect(config('brand.nav'))->keyBy('label');
    $social = config('brand.social');
    $siteUrl = config('brand.site_url');

    // Same items, labels and order as the lahorefan.com home page header.
    $nav = collect([
        ['key' => 'Home', 'label' => 'Home'],
        ['key' => 'About', 'label' => 'About Us'],
        ['key' => 'FAQs', 'label' => 'FAQs'],
        ['key' => 'Shop', 'label' => 'Shop'],
        ['key' => 'Contact', 'label' => 'Contact Us'],
        ['key' => 'Hybrid Econo Power', 'label' => 'Hybrid Econo Power'],
        ['key' => 'Conventional Motor', 'label' => 'Conventional Motor'],
    ])->map(fn ($item) => array_merge($brandNav[$item['key']], ['label' => $item['label']]));
@endphp
<header class="site-header">
    {{-- Top info bar: phone | tagline | social --}}
    <div class="lf-topbar">
        <div class="lf-topbar-grid">
            <div class="lf-topbar-col lf-topbar-left">
                <a href="tel:{{ config('brand.phone.tel') ?? '+923041116600' }}" class="lf-topbar-phone">
                    <i class="fas fa-phone" aria-hidden="true"></i>
                    <span>{{ config('brand.phone.display') ?? '+92 304 1116600' }}</span>
                </a>
            </div>

            <div class="lf-topbar-col lf-topbar-message">
                <span>{{ config('brand.tagline') ?? "Pakistan's 1st Designer Fan" }}</span>
            </div>

            <div class="lf-topbar-col lf-topbar-right">
                <div class="lf-social">
                    <a href="{{ $social['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="{{ $social['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4.5" />
                            <circle cx="18" cy="6" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </a>
                    <a href="{{ $social['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile / tablet header --}}
    <div class="lf-mobile-header d-lg-none">
        <div class="lf-mobile-bar">
            <a href="{{ $siteUrl }}" class="lf-logo">
                <img src="{{ asset('logo.png') }}" alt="Lahore Fan">
            </a>
            <button type="button" class="lf-mobile-toggle" aria-controls="mobileNavigation" aria-expanded="false" aria-label="Open menu">
                <i class="lf-hamburger" aria-hidden="true"></i>
            </button>
        </div>
        <div class="lf-mobile-actions">
            <a href="{{ route('where-to-buy') }}" class="btn btn-lf-solid">Dealers Location</a>
            <a href="{{ config('brand.ravian_url') }}" target="_blank" rel="noopener" class="btn btn-lf-solid">Ravian</a>
        </div>
        <nav id="mobileNavigation" class="lf-mobile-menu" aria-label="Mobile navigation" hidden>
            <ul>
                @foreach ($nav as $link)
                    <li>
                        <div class="lf-mobile-menu-row">
                            <a href="{{ $link['url'] }}" @class(['active' => $link['label'] === 'Home'])>{{ $link['label'] }}</a>
                            @isset($link['children'])
                                <button type="button" class="lf-mobile-shop-toggle" aria-controls="mobileShopLinks" aria-expanded="false" aria-label="Expand Shop categories">
                                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                </button>
                            @endisset
                        </div>
                        @isset($link['children'])
                            <ul id="mobileShopLinks" class="lf-mobile-submenu" hidden>
                                @foreach ($link['children'] as $child)
                                    <li><a href="{{ $child['url'] }}">{{ Str::title($child['label']) }}</a></li>
                                @endforeach
                            </ul>
                        @endisset
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>

    {{-- Desktop navigation --}}
    <nav class="navbar navbar-expand-lg lf-main-nav d-none d-lg-flex">
        <div class="container-fluid lf-header-inner">
            <a class="navbar-brand lf-logo" href="{{ $siteUrl }}">
                <img src="{{ asset('logo.png') }}" alt="Lahore Fan">
            </a>

            <div class="lf-nav-wrap">
                <ul class="navbar-nav lf-nav align-items-xl-center">
                    @foreach ($nav as $link)
                        <li class="nav-item {{ isset($link['children']) ? 'lf-dropdown' : '' }}">
                            <a class="nav-link {{ $link['label'] === 'Home' ? 'active' : '' }} {{ isset($link['children']) ? 'lf-dropdown-toggle' : '' }}" href="{{ $link['url'] }}">
                                {{ $link['label'] }}
                                @isset($link['children'])
                                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                @endisset
                            </a>
                            @isset($link['children'])
                                <ul class="lf-dropdown-menu">
                                    @foreach ($link['children'] as $child)
                                        <li><a href="{{ $child['url'] }}">{{ Str::title($child['label']) }}</a></li>
                                    @endforeach
                                </ul>
                            @endisset
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lf-cta-group">
                <a href="{{ route('where-to-buy') }}" class="btn btn-lf-solid">Dealers Location</a>
                <a href="{{ config('brand.ravian_url') }}" target="_blank" rel="noopener" class="btn btn-lf-solid">Ravian</a>
            </div>
        </div>
    </nav>
</header>
