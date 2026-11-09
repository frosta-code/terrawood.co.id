<!DOCTYPE html>
<html data-wf-page="{{ $page->wf_page_id ?? '68de9f894df3c35c556330e9' }}" data-wf-site="68de9f894df3c35c556330f6" lang="en" @if(!empty($wfCollection)) data-wf-collection="{{ $wfCollection }}" data-wf-item-slug="{{ $wfItemSlug ?? '' }}" @endif>
<head>
    <meta charset="utf-8"/>
    <link href="https://cdn.prod.website-files.com" rel="preconnect" crossorigin="anonymous"/>
    <title>{{ $page->meta_title ?: $page->title }}</title>
    <meta content="{{ $page->meta_description }}" name="description"/>
    <meta content="{{ $page->meta_title ?: $page->title }}" property="og:title"/>
    <meta content="{{ $page->meta_description }}" property="og:description"/>
    <meta content="{{ asset($page->og_image ?: 'uploads/seed/project-blog-01.webp') }}" property="og:image"/>
    <meta content="{{ $page->meta_title ?: $page->title }}" name="twitter:title"/>
    <meta content="{{ $page->meta_description }}" name="twitter:description"/>
    <meta content="{{ asset($page->og_image ?: 'uploads/seed/project-blog-01.webp') }}" name="twitter:image"/>
    <meta property="og:type" content="website"/>
    <meta content="summary_large_image" name="twitter:card"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="Webflow" name="generator"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <link href="{{ asset('assets/css/luzen-webflow.min.css') }}" rel="stylesheet" type="text/css"/>
    @php
        $isLightNav = ($page->navbar_variant ?? 'base') === 'bg-light';
        $navVarClass = $isLightNav ? 'w-variant-0d9e4ee0-eef9-7a70-72e8-eac8c44bf5c5' : '';
        $isNoStickyFooter = ($page->footer_variant ?? 'base') === 'no-sticky';
        $footerVarClass = $isNoStickyFooter ? 'w-variant-4e04700e-e15d-82c0-89bc-b8b721e6b8ac' : '';
        $useDetailScript = !empty($useDetailScript) || in_array($page->wf_page_id ?? '', ['68e52bfcc873dfffdeea191b', '68edf57551cef1583b4fc403', '68ede63d903f4ba374cf2781']);
    @endphp
    @if($isLightNav)
    <style>html.w-mod-js:not(.w-mod-ix3):is([animation="zoom"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([animation="zoom"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="heading"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="heading"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="description"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="description"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="button"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="button"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3) :is([animation="zoom"], [hero="heading"], [hero="description"], [hero="button"], [hero="stats"] > *) {visibility: hidden !important;}</style>
    @else
    <style>html.w-mod-js:not(.w-mod-ix3):is([animation="zoom"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([animation="zoom"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="heading"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="heading"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="description"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="description"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="button"]) {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3):is([hero="button"]) * {visibility: hidden !important;}html.w-mod-js:not(.w-mod-ix3) :is([animation="zoom"], [hero="heading"], [hero="description"], [hero="button"], [hero="stats"] > *, .nav_container) {visibility: hidden !important;}</style>
    @endif
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous"/>
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
    <script type="text/javascript">WebFont.load({  google: {    families: ["Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic","Geist:300,400,500,600,700","Inter:300,400,500,600,700"]  }});</script>
    <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
    @php
        $faviconPath = !empty($settings['site_favicon']) ? $settings['site_favicon'] : 'uploads/branding/terrawood-icon.png';
    @endphp
    <link href="{{ asset($faviconPath) }}" rel="icon" type="image/png"/>
    <link href="{{ asset($faviconPath) }}" rel="shortcut icon" type="image/x-icon"/>
    <link href="{{ asset($faviconPath) }}" rel="apple-touch-icon"/>
    @stack('styles')
</head>
<body>
<div class="page-wrapper">
    <div class="global-styles w-embed">
        <style>
        body {
          -webkit-font-smoothing: antialiased;
          -moz-osx-font-smoothing: grayscale;
          font-smoothing: antialiased;
          text-rendering: optimizeLegibility;
        }
        *[tabindex]:focus-visible,
          input[type="file"]:focus-visible {
           outline: 0.125rem solid #4d65ff;
           outline-offset: 0.125rem;
        }
        .inherit-color * {
            color: inherit;
        }
        .w-richtext > :not(div):first-child, .w-richtext > div:first-child > :first-child {
          margin-top: 0 !important;
        }
        .w-richtext>:last-child, .w-richtext ol li:last-child, .w-richtext ul li:last-child {
            margin-bottom: 0 !important;
        }
        .container-medium,.container-small, .container-large {
            margin-right: auto !important;
          margin-left: auto !important;
        }
        .text-style-3lines {
            display: -webkit-box;
            overflow: hidden;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }
        .text-style-2lines {
            display: -webkit-box;
            overflow: hidden;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        .display-inlineflex {
          display: inline-flex;
        }
        .hide {
          display: none !important;
        }
        @media screen and (max-width: 991px) {
            .hide, .hide-tablet {
                display: none !important;
            }
        }
        @media screen and (max-width: 767px) {
            .hide-mobile-landscape{
              display: none !important;
            }
        }
        @media screen and (max-width: 479px) {
            .hide-mobile{
              display: none !important;
            }
        }
        .margin-0 { margin: 0rem !important; }
        .padding-0 { padding: 0rem !important; }
        .spacing-clean { padding: 0rem !important; margin: 0rem !important; }
        .margin-top { margin-right: 0rem !important; margin-bottom: 0rem !important; margin-left: 0rem !important; }
        .padding-top { padding-right: 0rem !important; padding-bottom: 0rem !important; padding-left: 0rem !important; }
        .margin-right { margin-top: 0rem !important; margin-bottom: 0rem !important; margin-left: 0rem !important; }
        .padding-right { padding-top: 0rem !important; padding-bottom: 0rem !important; padding-left: 0rem !important; }
        .margin-bottom { margin-top: 0rem !important; margin-right: 0rem !important; margin-left: 0rem !important; }
        .padding-bottom { padding-top: 0rem !important; padding-right: 0rem !important; padding-left: 0rem !important; }
        .margin-left { margin-top: 0rem !important; margin-right: 0rem !important; margin-bottom: 0rem !important; }
        .padding-left { padding-top: 0rem !important; padding-right: 0rem !important; padding-bottom: 0rem !important; }
        .margin-horizontal { margin-top: 0rem !important; margin-bottom: 0rem !important; }
        .padding-horizontal { padding-top: 0rem !important; padding-bottom: 0rem !important; }
        .margin-vertical { margin-right: 0rem !important; margin-left: 0rem !important; }
        .padding-vertical { padding-right: 0rem !important; padding-left: 0rem !important; }
        .sidebar::-webkit-scrollbar { display: none; }
        .sidebar { -ms-overflow-style: none; scrollbar-width: none; }
        .spacer * { padding: 0 }

        /* Subtle rounded corners for all photos and image frames across public pages */
        .img-appear,
        .img-reveal,
        .img-bg,
        .project_blog-img,
        .team_card-img,
        .events_card-img,
        .about_hero-img,
        .success_img,
        .faq_img,
        .location_img,
        .overview_img,
        .project_hero-img,
        .gallery_img-one,
        .gallery_img-two,
        .gallery_img-three,
        .project-wrapper,
        .project_card {
            border-radius: 12px !important;
            overflow: hidden !important;
            transform: translateZ(0);
            -webkit-mask-image: -webkit-radial-gradient(white, black);
        }

        .img-parallax,
        .w-richtext figure img,
        .w-richtext img {
            border-radius: 12px;
        }

        /* Smooth Auto-Hide Navbar on Scroll Down (Leaves a sleek ~7px peek sliver) */
        .navbar {
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1) !important;
            will-change: transform;
        }

        .navbar.nav-hidden {
            /* Slide up mostly, leaving a sleek ~7px peek sliver of the bottom glass curve */
            transform: translateY(calc(-100% + 7px));
        }

        /* Hovering on the peek sliver at top of screen gently slides it back into view */
        .navbar.nav-hidden:hover {
            transform: translateY(0);
        }
        </style>
    </div>

    <!-- NAVBAR -->
    <div data-animation="default" class="navbar w-nav" data-wf--navbar--variant="{{ $page->navbar_variant ?? 'base' }}" data-easing2="ease-in-back" data-easing="ease-out" data-collapse="medium" data-w-id="ae325653-9da0-de55-8898-f8879668e400" role="banner" data-no-scroll="1" data-duration="500">
        <div class="padding-global is-nav">
            <div class="nav_container {{ $navVarClass }}">
                @php
                    $ctaUrl = $settings['navbar_cta_url'] ?? '';
                    $ctaText = $settings['navbar_cta_text'] ?? 'Katalog Kami';
                    $forceDownload = !empty($settings['navbar_cta_download']);
                    $isPdfOrDoc = preg_match('/\.(pdf|doc|docx|zip)(\?.*)?$/i', trim($ctaUrl));
                    
                    if (preg_match('/^(\+?62|08)[0-9\-\s]+$/', trim($ctaUrl))) {
                        $ctaDigits = preg_replace('/[^0-9]/', '', $ctaUrl);
                        if (str_starts_with($ctaDigits, '0')) {
                            $ctaDigits = '62' . substr($ctaDigits, 1);
                        }
                        $ctaHref = 'https://wa.me/' . $ctaDigits;
                    } elseif (!empty($ctaUrl)) {
                        $ctaHref = str_starts_with($ctaUrl, 'http') ? $ctaUrl : asset($ctaUrl);
                    } else {
                        $ctaHref = '#';
                    }
                    $ctaIsExternal = str_starts_with($ctaHref, 'http');
                @endphp
                <div class="navbar_content">
                    <a href="{{ url('/') }}" aria-current="page" class="navbar_logo-link w-nav-brand {{ request()->is('/') ? 'w--current' : '' }}">
                        @if(($settings['navbar_logo_type'] ?? 'image') === 'image' && !empty($settings['navbar_logo_image'] ?? 'uploads/branding/terrawood-logo.webp'))
                            <img src="{{ asset($settings['navbar_logo_image'] ?: 'uploads/branding/terrawood-logo.webp') }}" alt="{{ config('app.name') }}" style="height: 30px; width: auto; display: block; {{ $isLightNav ? 'filter: brightness(0.1);' : '' }}"/>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 32 16" fill="none" class="nav_svg {{ $navVarClass }}">
                                <path d="M32.0001 11.633L32.0001 15.5229C26.0111 15.5229 22.0185 12.1468 20.7708 10.4587L20.7708 15.5229L16.8809 15.5229L16.8809 0.477069L20.7708 0.477069C21.2405 9.6367 28.4527 11.7309 32.0001 11.633Z" fill="currentColor"></path>
                                <path d="M-0.000125545 11.633L-0.000125885 15.5229C5.98886 15.5229 9.98153 12.1468 11.2292 10.4587L11.2292 15.5229L15.1191 15.5229L15.1191 0.477069L11.2292 0.477069C10.7595 9.6367 3.54727 11.7309 -0.000125545 11.633Z" fill="currentColor"></path>
                            </svg>
                        @endif
                    </a>
                    <div class="nav_wrap">
                        <nav role="navigation" class="nav_mobile {{ $navVarClass }} w-nav-menu">
                            <div class="navbar_list {{ $navVarClass }}">
                                @foreach(($allMenus['navbar'] ?? []) as $navItem)
                                    @php
                                        $navHref = str_starts_with($navItem->url, 'http') ? $navItem->url : url($navItem->url);
                                    @endphp
                                    <a href="{{ $navHref }}" class="nav_links w-nav-link {{ $navVarClass }}">{{ $navItem->label }}</a>
                                @endforeach

                                @if(($settings['navbar_dropdown_enabled'] ?? '1') === '1')
                                @php
                                    $activeDropdownCols = collect(['dropdown_col_1', 'dropdown_col_2', 'dropdown_col_3', 'dropdown_col_4'])
                                        ->filter(fn($colKey) => !empty($allMenus[$colKey]) && count($allMenus[$colKey]) > 0)
                                        ->values();
                                    $colCount = max(1, $activeDropdownCols->count());
                                @endphp
                                <div data-delay="0" data-hover="false" data-w-id="ae325653-9da0-de55-8898-f8879668e415" class="nav_dropdown w-dropdown">
                                    <div class="nav_links {{ $navVarClass }} is-dropdown w-dropdown-toggle" style="display:inline-flex;align-items:center;gap:0.35rem;">
                                        <div>{{ $settings['navbar_dropdown_label'] ?? 'Pages' }}</div>
                                        <div class="nav_link-icon" style="display:inline-flex;align-items:center;justify-content:center;width:14px;height:14px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </div>
                                    </div>
                                    <nav class="nav_link-dropdown w-dropdown-list">
                                        <div class="nav_dropdown-wrap {{ $navVarClass }}">
                                            <div class="nav_dropdown-content" style="grid-template-columns: repeat({{ $colCount }}, minmax(9.5rem, 1fr));">
                                                @foreach($activeDropdownCols as $colKey)
                                                    <div class="nav_dropdown-column is-desktop">
                                                        @foreach($allMenus[$colKey] as $dItem)
                                                            <a href="{{ str_starts_with($dItem->url, 'http') ? $dItem->url : url($dItem->url) }}" class="nav_dropdown-link {{ $navVarClass }} w-dropdown-link">{{ $dItem->label }}</a>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                                @foreach($activeDropdownCols as $colKey)
                                                    <div class="nav_dropdown-column is-mobile">
                                                        @foreach($allMenus[$colKey] as $dItem)
                                                            <a href="{{ str_starts_with($dItem->url, 'http') ? $dItem->url : url($dItem->url) }}" class="nav_dropdown-link {{ $navVarClass }} w-dropdown-link">{{ $dItem->label }}</a>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </nav>
                                </div>
                                @endif
                                <div class="hide-desktop" style="margin-top: 1rem; padding: 0.5rem 0; width: 100%;">
                                    <a data-track-event="click_katalog_navbar_mobile" href="{{ $ctaHref }}" @if($ctaIsExternal || $isPdfOrDoc) target="_blank" rel="noopener noreferrer" @endif @if($forceDownload || $isPdfOrDoc) download @endif class="button w-variant-6cfcba72-296a-e46f-65d6-adbf5fec6199 w-inline-block" style="width: 100%; justify-content: center;">
                                        <div class="button_content" style="display:inline-flex; align-items:center; gap:7px;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; transform: translateY(-0.5px);">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7 10 12 15 17 10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                            <div style="position:relative; overflow:clip;">
                                                <div class="button-text">{{ $ctaText }}</div>
                                                <div class="button-text is-two">{{ $ctaText }}</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </nav>
                    </div>
                    <div class="login-wrap hide-tablet">
                        <a data-wf--button--variant="small" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" data-track-event="click_katalog_navbar" href="{{ $ctaHref }}" @if($ctaIsExternal || $isPdfOrDoc) target="_blank" rel="noopener noreferrer" @endif @if($forceDownload || $isPdfOrDoc) download @endif class="button w-variant-6cfcba72-296a-e46f-65d6-adbf5fec6199 w-inline-block">
                            <div class="button_content" style="display:inline-flex; align-items:center; gap:7px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; transform: translateY(-0.5px);">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                <div style="position:relative; overflow:clip;">
                                    <div class="button-text">{{ $ctaText }}</div>
                                    <div class="button-text is-two">{{ $ctaText }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="menu-button w-nav-button">
                        <div class="nav-button_component">
                            <div class="nav-button_line is-first"></div>
                            <div class="nav-button_line is-second"></div>
                            <div class="nav-button_line is-third"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="main-wrapper">
        @yield('content')

        <!-- FOOTER -->
        <section data-wf--footer--variant="{{ $page->footer_variant ?? 'base' }}" class="section_footer bg-primary {{ $footerVarClass }}">
            <div class="footer_spacer {{ $footerVarClass }}"></div>
            <div class="padding-global is-footer {{ $footerVarClass }}">
                <div class="container-large">
                    <div class="footer_layout">
                        <div class="max-description is-15rem">
                            <div class="text-4xl scroll-into-view">{{ $settings['footer_tagline'] ?? 'Transforming interiors elevating lives' }}</div>
                        </div>
                        <div class="footer_links-layout">
                            @foreach(['footer_col_1', 'footer_col_2', 'footer_col_3'] as $fIdx => $fColKey)
                                @if(!empty($allMenus[$fColKey]) && count($allMenus[$fColKey]) > 0)
                                <div @if($fIdx === 0) id="w-node-_4e7deb0b-7713-7439-dab1-318314dede7a-14dede71" @endif class="footer_links scroll-into-view">
                                    @foreach($allMenus[$fColKey] as $fItem)
                                        <a data-w-id="e80dd808-9596-9f3d-486e-62457770e768" href="{{ str_starts_with($fItem->url, 'http') ? $fItem->url : url($fItem->url) }}" class="footer_link w-inline-block">
                                            <div class="clip">
                                                <div class="link">{{ $fItem->label }}</div>
                                                <div class="link-line"></div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @if(($settings['footer_show_contact_bar'] ?? '0') === '1')
                        <div class="scroll-into-view" style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:1.5rem; padding-top:2rem; margin-top:2rem; border-top:1px solid rgba(255,255,255,0.12); color:rgba(255,255,255,0.7); font-size:0.9rem;">
                            <div>
                                @if(!empty($settings['company_address'])) <span>{{ $settings['company_address'] }}</span> @endif
                                @if(!empty($settings['company_email'])) &nbsp;&bull;&nbsp; <a href="mailto:{{ $settings['company_email'] }}" style="color:inherit;">{{ $settings['company_email'] }}</a> @endif
                                @if(!empty($settings['company_phone'])) &nbsp;&bull;&nbsp; <a href="tel:{{ $settings['company_phone'] }}" style="color:inherit;">{{ $settings['company_phone'] }}</a> @endif
                            </div>
                            <div style="display:flex; gap:1rem;">
                                @if(!empty($settings['social_instagram'])) <a href="{{ $settings['social_instagram'] }}" target="_blank" style="color:inherit;">Instagram</a> @endif
                                @if(!empty($settings['social_linkedin'])) <a href="{{ $settings['social_linkedin'] }}" target="_blank" style="color:inherit;">LinkedIn</a> @endif
                                @if(!empty($settings['social_facebook'])) <a href="{{ $settings['social_facebook'] }}" target="_blank" style="color:inherit;">Facebook</a> @endif
                                @if(!empty($settings['social_whatsapp'])) <a href="{{ $settings['social_whatsapp'] }}" target="_blank" style="color:inherit;">WhatsApp</a> @endif
                            </div>
                        </div>
                    @endif
                    @php
                        $footerLogoPath = $settings['footer_logo_image'] ?? 'uploads/seed/luzen.svg';
                        $footerBrandText = $settings['footer_brand_text'] ?? 'Terra';
                    @endphp
                    @if(empty($footerLogoPath) || $footerLogoPath === 'uploads/seed/luzen.svg')
                        <svg width="1309" height="453" viewBox="0 0 1309 453" fill="none" xmlns="http://www.w3.org/2000/svg" class="footer_logo" style="display:block; width:100%; height:auto;">
                            <text x="50%" y="435" text-anchor="middle" fill="#ffffff" font-family="'Geist', 'Inter', sans-serif" font-size="555" font-weight="500" letter-spacing="-0.04em" textLength="1295" lengthAdjust="spacingAndGlyphs">{{ $footerBrandText }}</text>
                        </svg>
                    @else
                        <img src="{{ asset($footerLogoPath) }}" loading="lazy" alt="{{ $footerBrandText }}" class="footer_logo"/>
                    @endif
                </div>
            </div>
        </section>
    </main>
</div>

@php
    $activeLocale = $currentLocale ?? \App\Services\AutoTranslatorService::currentLocale();
@endphp
<style>
    .tw-lang-switcher {
        position: fixed;
        left: 16px;
        bottom: 16px;
        z-index: 2147483640;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(22, 22, 21, 0.78);
        -webkit-backdrop-filter: blur(16px);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 4px 6px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        font-family: 'Inter', 'Geist', sans-serif;
    }
    .tw-lang-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.72);
        padding: 0 4px 0 5px;
    }
    .tw-lang-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        letter-spacing: 0.03em;
        text-decoration: none !important;
        color: rgba(255, 255, 255, 0.65);
        transition: all 0.2s ease;
    }
    .tw-lang-btn:hover {
        color: #ffffff;
    }
    .tw-lang-btn.is-active {
        background: #ffffff;
        color: #161615;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
</style>
<div class="tw-lang-switcher notranslate" translate="no" aria-label="Language Switcher">
    <span class="tw-lang-icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="2" y1="12" x2="22" y2="12"></line>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
        </svg>
    </span>
    <a href="{{ route('lang.switch', 'id') }}" class="tw-lang-btn {{ $activeLocale === 'id' ? 'is-active' : '' }}" title="Bahasa Indonesia">ID</a>
    <a href="{{ route('lang.switch', 'en') }}" class="tw-lang-btn {{ $activeLocale === 'en' ? 'is-active' : '' }}" title="English">EN</a>
</div>

@if(($settings['wa_badge_enabled'] ?? '1') === '1')
    @php
        $rawWaPhone = $settings['wa_badge_phone'] ?? '+62 813-8565-5949';
        if (str_starts_with($rawWaPhone, 'http')) {
            $waBadgeHref = $rawWaPhone;
        } else {
            $digitsOnly = preg_replace('/[^0-9]/', '', $rawWaPhone);
            if (str_starts_with($digitsOnly, '0')) {
                $digitsOnly = '62' . substr($digitsOnly, 1);
            }
            $waMsg = trim($settings['wa_badge_message'] ?? '');
            $waBadgeHref = 'https://wa.me/' . $digitsOnly . ($waMsg !== '' ? '?text=' . rawurlencode($waMsg) : '');
        }
        $waBadgeText = $settings['wa_badge_text'] ?? 'Get in touch';
        $waArrowEnabled = ($settings['wa_badge_arrow_enabled'] ?? '1') === '1';
    @endphp
    <style>
        .tw-wa-floating-wrap {
            position: fixed;
            right: 16px;
            bottom: 16px;
            z-index: 2147483640;
            display: flex;
            align-items: center;
            gap: 10px;
            pointer-events: none;
        }
        .tw-wa-arrow-indicator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #16a34a;
            filter: drop-shadow(0 2px 6px rgba(255, 255, 255, 0.95)) drop-shadow(0 1px 3px rgba(0, 0, 0, 0.22));
            animation: twWaArrowPoint 1.35s ease-in-out infinite;
        }
        @keyframes twWaArrowPoint {
            0%, 100% {
                transform: translateX(-7px);
                opacity: 0.72;
            }
            50% {
                transform: translateX(2px);
                opacity: 1;
            }
        }
        .tw-wa-badge {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #ffffff;
            color: #171717;
            padding: 8px 13px;
            border-radius: 6px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.06);
            text-decoration: none !important;
            font-family: 'Inter', 'Geist', sans-serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            letter-spacing: -0.01em;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .tw-wa-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.16), 0 2px 5px rgba(22, 163, 74, 0.15);
            border-color: rgba(22, 163, 74, 0.35);
            color: #171717;
        }
        .tw-wa-badge-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            color: #16a34a;
            flex-shrink: 0;
        }
        .w-dropdown-toggle.w--open .nav_link-icon {
            transform: rotate(180deg);
        }
        .nav_link-icon {
            transition: transform 0.25s ease;
        }
    </style>
    <div class="tw-wa-floating-wrap">
        @if($waArrowEnabled)
        <div class="tw-wa-arrow-indicator" aria-hidden="true">
            <!-- Line-type Arrow pointing toward the WhatsApp badge -->
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="20" viewBox="0 0 28 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="2" y1="10" x2="24" y2="10"></line>
                <polyline points="17 3 24 10 17 17"></polyline>
            </svg>
        </div>
        @endif
        <a href="{{ $waBadgeHref }}" data-track-event="click_get_in_touch" target="_blank" rel="noopener noreferrer" class="tw-wa-badge" title="{{ $waBadgeText }} ({{ $rawWaPhone }})">
            <span class="tw-wa-badge-icon">
                <!-- Line-type WhatsApp Icon in Green -->
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                    <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
                </svg>
            </span>
            <span>{{ $waBadgeText }}</span>
        </a>
    </div>
@endif

<script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/webflow.schunk.1.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/webflow.schunk.2.js') }}" type="text/javascript"></script>
@if(!empty($useDetailScript))
<script src="{{ asset('assets/js/webflow.detail.js') }}" type="text/javascript"></script>
@else
<script src="{{ asset('assets/js/webflow.main.js') }}" type="text/javascript"></script>
@endif
<script src="{{ asset('assets/js/gsap.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/SplitText.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/ScrollTrigger.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/lenis.min.js') }}" type="text/javascript"></script>
<style>
    html.lenis, html.lenis body { height: auto; }
    .lenis.lenis-smooth { scroll-behavior: auto !important; }
    .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
    .lenis.lenis-stopped { overflow: hidden; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Lenis !== 'undefined') {
        var lenis = new Lenis({
            duration: 1.2,
            easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 0.95,
            touchMultiplier: 1.5
        });

        if (typeof ScrollTrigger !== 'undefined') {
            lenis.on('scroll', ScrollTrigger.update);
        }

        if (typeof gsap !== 'undefined' && gsap.ticker) {
            gsap.ticker.add(function (time) {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        } else {
            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                var targetId = this.getAttribute('href');
                if (targetId && targetId.length > 1) {
                    var targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        lenis.scrollTo(targetEl, { offset: -40 });
                    }
                }
            });
        });
    }

    // Auto-hide Navbar on scroll down, reveal on scroll up (leaving ~7px peek sliver)
    (function () {
        var navbar = document.querySelector('.navbar');
        if (!navbar) return;

        var lastScrollY = window.pageYOffset || 0;
        var ticking = false;
        var threshold = 80;

        function updateNavbarVisibility(currentScrollY) {
            // Near the top of the page -> always show full navbar
            if (currentScrollY <= threshold) {
                navbar.classList.remove('nav-hidden');
                lastScrollY = currentScrollY;
                return;
            }

            // Keep full navbar if mobile menu or dropdown is currently open
            var hasOpenMenu = document.querySelector('.w-nav-menu.w--open, .w-nav-button.w--open, .w-dropdown-list.w--open');
            if (hasOpenMenu) {
                navbar.classList.remove('nav-hidden');
                lastScrollY = currentScrollY;
                return;
            }

            var delta = currentScrollY - lastScrollY;
            if (delta > 8) {
                // Scrolling down -> hide navbar (sliver peeks)
                navbar.classList.add('nav-hidden');
            } else if (delta < -6) {
                // Scrolling up -> show navbar
                navbar.classList.remove('nav-hidden');
            }

            lastScrollY = currentScrollY;
        }

        if (typeof lenis !== 'undefined') {
            lenis.on('scroll', function (e) {
                updateNavbarVisibility(e.scroll);
            });
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    updateNavbarVisibility(window.pageYOffset || document.documentElement.scrollTop);
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    })();
});

document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-track-event]');
    if (!el) return;
    var evtName = el.getAttribute('data-track-event');
    if (!evtName) return;
    try {
        fetch("{{ route('track.event') }}", {
            method: 'POST',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ event: evtName })
        });
    } catch (err) {}
});
</script>
@stack('scripts')
</body>
</html>
