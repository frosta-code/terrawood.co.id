@extends('layouts.frontend')

@section('content')
    <section class="section_location bg-default">
        <div class="padding-global">
            <div class="container-large">
                <div class="location_hero">
                    <div>
                        <h1 hero="heading" class="h2">{{ $content['location_headline'] ?? 'Schedule an appointment to bring your project' }}</h1>
                        <div class="spacer-xlarge"></div>
                        <div class="overflow-hidden">
                            <div hero="description">{{ $content['location_description'] ?? 'We’re available Monday to Friday, from 9:00 AM to 7:00 PM, and we’re here to help you bring your vision to life. Don’t hesitate to reach out and set up a time that works best for you!' }}</div>
                        </div>
                        <div class="spacer">
                            <div style="height:2.5rem" class="spacer-desktop"></div>
                            <div style="height:2.5rem" class="spacer-tablet"></div>
                            <div style="height:2rem" class="spacer-mobile"></div>
                        </div>
                        <div hero="button" class="button-wrapper">
                            <a data-wf--button--variant="secondary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ str_starts_with($content['location_btn_url'] ?? '/contact', 'http') ? ($content['location_btn_url'] ?? '/contact') : url($content['location_btn_url'] ?? '/contact') }}" class="button w-variant-9b956ad1-e1ab-3767-71a4-2055c0538792 w-inline-block">
                                <div class="button_content">
                                    <div class="button-text">{{ $content['location_btn_text'] ?? 'Book a Consultation' }}</div>
                                    <div class="button-text is-two">{{ $content['location_btn_text'] ?? 'Book a Consultation' }}</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="location_img img-appear">
                        <img src="{{ asset($content['map_image'] ?? 'uploads/seed/map.avif') }}" loading="lazy" alt="Location Map" class="img-parallax"/>
                        <div class="img-wrap"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="padding-section-medium"></div>
    </section>

    <section class="section_districts bg-primary">
        <div class="padding-section-large"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="district_grid">
                    @php
                        $districts = $content['districts'] ?? [
                            ['title' => 'District 1', 'address' => '3855 Steve Hill, South Herta, Ohio, 469-602-2510', 'url' => '#'],
                            ['title' => 'District 2', 'address' => '1404 Arielle Lodge, Lake Abbigailfort, Montana, 480-594-2099', 'url' => '#'],
                            ['title' => 'District 3', 'address' => '2534 Bednar Heights, Caseyborough, Maine, 420-324-2199', 'url' => '#'],
                        ];
                    @endphp
                    @foreach($districts as $dist)
                    <div class="district_card scroll-into-view">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 32 32" fill="none" class="icon-1x1-large">
                                <path d="M28 30V8H22V2H4V30H0V32H14V26H18V32H32V30H28ZM12 22H8V18H12V22ZM12 16H8V12H12V16ZM12 10H8V6H12V10ZM18 22H14V18H18V22ZM18 16H14V12H18V16ZM18 10H14V6H18V10ZM26 22H22V18H26V22ZM26 16H22V12H26V16Z" fill="currentColor"></path>
                            </svg>
                            <div class="spacer-xlarge"></div>
                            <div class="text-2xl">{{ $dist['title'] ?? '' }}</div>
                            <div class="spacer-small"></div>
                            <div class="text-color-subtle">{{ $dist['address'] ?? '' }}</div>
                        </div>
                        <a data-wf--button--variant="tertiary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $dist['url'] ?? '#' }}" class="button w-variant-ae42f059-7ee0-00c5-607d-3a02bbcf14d1 w-inline-block">
                            <div class="button_content">
                                <div class="button-text">{{ ($currentLocale ?? 'id') === 'en' ? 'Direction' : 'Petunjuk Arah' }}</div>
                                <div class="button-text is-two">{{ ($currentLocale ?? 'id') === 'en' ? 'Direction' : 'Petunjuk Arah' }}</div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="padding-section-large"></div>
    </section>

    @include('frontend.partials.bottom-cta', ['ctaSection' => $bottomCta])
@endsection
