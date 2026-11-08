@php
    $useDetailScript = true;
    $content = $page->content_json ?? [];
@endphp
@extends('layouts.frontend')

@section('content')
<section class="section_faq bg-default" style="padding-top: 6rem;">
    <div class="padding-section-large"></div>
    <div class="padding-global">
        <div class="container-large">
            @if($categories->count() > 1)
                <div class="scroll-into-view" style="display:flex; flex-wrap:wrap; gap:0.75rem; margin-bottom:3rem;">
                    <a href="{{ url('/faq') }}" class="button {{ !$activeCategory ? '' : 'w-variant-9b956ad1-e1ab-3767-71a4-2055c0538792' }} w-inline-block" style="padding: 0.65rem 1.25rem;">
                        <div class="button_content">
                            <div class="button-text">{{ ($currentLocale ?? 'id') === 'en' ? 'All Categories' : 'Semua Kategori' }}</div>
                            <div class="button-text is-two">{{ ($currentLocale ?? 'id') === 'en' ? 'All Categories' : 'Semua Kategori' }}</div>
                        </div>
                    </a>
                    @foreach($categories as $catName)
                        <a href="{{ url('/faq?category=' . urlencode($catName)) }}" class="button {{ $activeCategory === $catName ? '' : 'w-variant-9b956ad1-e1ab-3767-71a4-2055c0538792' }} w-inline-block" style="padding: 0.65rem 1.25rem;">
                            <div class="button_content">
                                <div class="button-text">{{ $catName }}</div>
                                <div class="button-text is-two">{{ $catName }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
            <div class="faq_grid">
                <div class="faq_grid-left">
                    <div class="faq_img img-appear">
                        <img src="{{ asset($content['side_image'] ?? 'uploads/seed/faq-img.avif') }}" loading="lazy" alt="FAQs" class="img-parallax"/>
                        <div class="img-wrap"></div>
                    </div>
                    <div class="heading_number scroll-into-view">
                        <div class="text-6xl">{{ $content['section_number'] ?? '01' }}</div>
                        <div>{{ $content['section_label'] ?? 'FAQs' }}</div>
                    </div>
                </div>
                <div class="faq_layout">
                    <h1 hero="heading" class="text-5xl scroll-into-view">{{ $content['hero_heading'] ?? 'Answers to Your Frequently Asked Questions' }}</h1>
                    @if(!empty($content['hero_description']))
                        <div hero="description" class="text-color-secondary" style="margin-top: 1rem;">{{ $content['hero_description'] }}</div>
                    @endif
                    <div class="faq_list">
                        @foreach($faqs as $faqItem)
                        <div data-w-id="acdbe11f-070c-378b-0915-d948d0b0ebf4" class="accordion scroll-into-view">
                            <div class="accordion_top">
                                <h3 class="text-xl">{{ $faqItem->question }}</h3>
                                <div class="accordion_icon">
                                    <div class="line-horizontal"></div>
                                    <div class="line-vertical"></div>
                                </div>
                            </div>
                            <div class="accordion_bottom">
                                <div class="text-color-secondary">{!! $faqItem->answer !!}</div>
                                <div class="spacer-xlarge"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="padding-section-large"></div>
</section>

@include('frontend.partials.bottom-cta')
@endsection
