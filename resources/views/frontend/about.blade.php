@extends('layouts.frontend')

@section('content')
@foreach($sections as $sec)
    @php $extra = $sec->extra_json ?? []; @endphp

    {{-- 01. ABOUT HERO --}}
    @if($sec->section_key === 'about_hero')
    @php
        $btn1Url = str_starts_with($extra['btn1_url'] ?? '', 'http') ? $extra['btn1_url'] : url($extra['btn1_url'] ?? '/contact/contact-v1');
        $btn2Url = str_starts_with($extra['btn2_url'] ?? '', 'http') ? $extra['btn2_url'] : url($extra['btn2_url'] ?? '/projects');
        $partnerLogos = $extra['partner_logos'] ?? [
            'uploads/seed/Logo.svg',
            'uploads/seed/Logo-1.svg',
            'uploads/seed/Logo-2.svg',
            'uploads/seed/Logo-3.svg',
        ];
    @endphp
    <section class="section_about-hero">
        <div class="padding-global">
            <div class="container-large">
                <div class="about_hero">
                    <div class="about_hero-left">
                        <div class="about_hero_content">
                            <div class="about_hero-title">
                                <h1 hero="heading" class="text-6xl">{{ $sec->title }}</h1>
                                <div hero="heading">{{ $sec->subtitle }}</div>
                            </div>
                            <div hero="button" class="buttons-wrapper">
                                <a data-wf--button--variant="primary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $btn1Url }}" class="button w-inline-block">
                                    <div class="button_content">
                                        <div class="button-text">{{ $extra['btn1_text'] ?? 'Book a Consultation' }}</div>
                                        <div class="button-text is-two">{{ $extra['btn1_text'] ?? 'Book a Consultation' }}</div>
                                    </div>
                                </a>
                                <a data-wf--button--variant="tertiary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $btn2Url }}" class="button w-variant-ae42f059-7ee0-00c5-607d-3a02bbcf14d1 w-inline-block">
                                    <div class="button_content">
                                        <div class="button-text">{{ $extra['btn2_text'] ?? 'Learn more' }}</div>
                                        <div class="button-text is-two">{{ $extra['btn2_text'] ?? 'Learn more' }}</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div hero="stats">
                            <div>{{ $sec->content ?: 'Our partners' }}</div>
                            <div class="spacer-medium"></div>
                            <div animation="loop" data-w-id="7640c7d2-49ae-bee4-0fe0-ebe1dd985b26" class="loop">
                                <div animation="gradient" class="loop_gradient"></div>
                                <div animation="gradient" class="loop_gradient is-right"></div>
                                @for($loopRepeat = 0; $loopRepeat < 3; $loopRepeat++)
                                <div style="-webkit-transform:translate3d(0%, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0%, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0%, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0%, 0, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0)" class="loop_logo">
                                    @foreach($partnerLogos as $logoPath)
                                        <img loading="lazy" src="{{ asset($logoPath) }}" alt="" class="logos_img"/>
                                    @endforeach
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <div data-w-id="f847f436-9bf6-b569-5282-03e9740ccce4" class="about_hero-img img-reveal">
                        <img src="{{ asset($sec->image_primary ?: 'uploads/seed/about-hero.avif') }}" loading="lazy" style="-webkit-transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0)" alt="{{ $sec->title }}" class="img-parallax"/>
                        <div class="img-wrap is-dark"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 02. ABOUT SUCCESS --}}
    @elseif($sec->section_key === 'about_success')
    <section class="section_success bg-default">
        <div class="padding-section-small"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="heading-success">
                    <div class="heading_number scroll-into-view">
                        <div class="text-6xl">{{ $sec->section_number }}</div>
                        <div>{{ $sec->section_label }}</div>
                    </div>
                    <div class="max-heading is-49rem">
                        <div class="text-5xl scroll-into-view">{{ $sec->title }}</div>
                    </div>
                </div>
                <div class="spacer">
                    <div STYLE="padding-top:16%" class="spacer-desktop"></div>
                    <div STYLE="padding-top:10%" class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
                <div class="success_list">
                    @foreach($milestones as $ms)
                    <div class="stats-item scroll-into-view">
                        <div class="stats_data">
                            @php
                                $hl = $ms->headline ?: ($ms->number_value . ($ms->symbol ?? ''));
                            @endphp
                            <div class="text-5xl" style="{{ mb_strlen($hl) > 6 ? 'font-size: clamp(1.5rem, 2.5vw, 2.25rem); line-height: 1.2;' : '' }}">{{ $hl }}</div>
                        </div>
                        <div>{{ $ms->description }}</div>
                    </div>
                    @endforeach
                </div>
                <div class="spacer">
                    <div STYLE="height:2.25rem" class="spacer-desktop"></div>
                    <div STYLE="height:2.25rem" class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
                @if($sec->image_primary)
                <div class="success_img img-appear">
                    <img src="{{ asset($sec->image_primary) }}" loading="lazy" alt="{{ $sec->title }}" class="img-parallax"/>
                    <div class="img-wrap"></div>
                </div>
                @endif
            </div>
        </div>
        <div class="padding-section-small"></div>
    </section>

    {{-- 03. ABOUT MISSION --}}
    @elseif($sec->section_key === 'about_mission')
    @php $cards = $extra['cards'] ?? []; @endphp
    <section class="section_mission">
        <div class="padding-section-large"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="heading is-mission">
                    <div class="heading_number scroll-into-view">
                        <div class="text-6xl">{{ $sec->section_number }}</div>
                        <div>{{ $sec->section_label }}</div>
                    </div>
                    <div>
                        <h2 class="text-5xl scroll-into-view">{{ $sec->title }}</h2>
                        <div class="spacer-xlarge"></div>
                        <div class="max-description is-40rem scroll-into-view">
                            <div class="text-color-subtle">{{ $sec->subtitle }}</div>
                        </div>
                    </div>
                </div>
                <div class="spacer">
                    <div STYLE="padding-top:7.5%" class="spacer-desktop"></div>
                    <div STYLE="padding-top:14%  " class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
                <div class="mission_grid">
                    @foreach($cards as $cIdx => $card)
                        @if($cIdx === 2)
                        <div id="w-node-_520f9491-edbc-cda5-32dc-3c2046ab41a5-d3e48f6d">
                            <div data-wf--mission-card--variant="base" class="mission_card scroll-into-view">
                                <img src="{{ asset($card['icon'] ?? 'uploads/seed/hammer.svg') }}" loading="lazy" alt="" class="mission_icon"/>
                                <div class="mission_text">
                                    <h3 class="text-2xl">{{ $card['title'] ?? '' }}</h3>
                                    <div>{{ $card['description'] ?? '' }}</div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div data-wf--mission-card--variant="base" class="mission_card scroll-into-view">
                            <img src="{{ asset($card['icon'] ?? 'uploads/seed/search.svg') }}" loading="lazy" alt="" class="mission_icon"/>
                            <div class="mission_text">
                                <h3 class="text-2xl">{{ $card['title'] ?? '' }}</h3>
                                <div>{{ $card['description'] ?? '' }}</div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="padding-section-large"></div>
    </section>

    {{-- 04. ABOUT JOURNEY / TIMELINE --}}
    @elseif($sec->section_key === 'about_journey')
    @php $steps = $extra['steps'] ?? []; @endphp
    <section class="section-journey bg-default">
        <div class="padding-section-small"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="heading is-journey">
                    <div class="heading_number scroll-into-view">
                        <div class="text-6xl">{{ $sec->section_number }}</div>
                        <div>{{ $sec->section_label }}</div>
                    </div>
                    <div class="max-heading is-49rem scroll-into-view">
                        <h2 class="journey_paragraph">{{ $sec->title }}</h2>
                    </div>
                </div>
                <div class="spacer">
                    <div STYLE="padding-top:17.5%" class="spacer-desktop"></div>
                    <div STYLE="padding-top:17.5%" class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
            </div>
        </div>
        <div class="journey_timeline">
            @foreach($steps as $sIdx => $step)
            <div class="timeline-step {{ $sIdx === 0 ? 'is-one' : ($sIdx === count($steps) - 1 ? 'is-four' : '') }}">
                <div class="text-5xl">{{ $step['year'] ?? '' }}</div>
                <div class="timeline_path-container">
                    <div class="timeline_point">
                        <div class="timeline_circle"></div>
                    </div>
                    <div class="timeline_path"></div>
                </div>
                <div class="timeline-info">
                    <div class="text-2xl">{{ $step['title'] ?? '' }}</div>
                    <div class="text-color-secondary">{{ $step['description'] ?? '' }}</div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="padding-section-small"></div>
    </section>

    {{-- 05. ABOUT TEAM --}}
    @elseif($sec->section_key === 'about_team')
    @php $members = $extra['members'] ?? []; @endphp
    <section class="section_team bg-secondary">
        <div class="padding-section-large"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="text-align-center">
                    <h2 class="h3 scroll-into-view">{{ $sec->title }}</h2>
                    <div class="spacer-xlarge"></div>
                    <div class="text-color-secondary scroll-into-view">{{ $sec->subtitle }}</div>
                </div>
                <div class="spacer">
                    <div STYLE="height:3rem" class="spacer-desktop"></div>
                    <div STYLE="height:3rem" class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
                <div class="w-dyn-list">
                    <div role="list" class="members_grid w-dyn-items">
                        @foreach($members as $mem)
                        <div role="listitem" class="w-dyn-item">
                            <div data-w-id="520a3843-08e6-88c3-39f2-736fcd24207e" class="team_card">
                                <a href="{{ $mem['url'] ?? '#' }}" class="w-inline-block">
                                    <div class="team_card-img scroll-into-view">
                                        <img src="{{ asset($mem['image'] ?? 'uploads/seed/team-member01.webp') }}" loading="lazy" alt="{{ $mem['name'] ?? '' }}" class="img-parallax"/>
                                    </div>
                                    <div class="text-2xl scroll-into-view">{{ $mem['name'] ?? '' }}</div>
                                    <div class="scroll-into-view">{{ $mem['role'] ?? '' }}</div>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="padding-section-large"></div>
    </section>

    {{-- 06. ABOUT FAQ --}}
    @elseif($sec->section_key === 'about_faq')
    <section class="section_faq bg-default">
        <div class="padding-section-large"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="faq_grid">
                    <div class="faq_grid-left">
                        <div class="faq_img img-appear">
                            <img src="{{ asset($sec->image_primary ?: 'uploads/seed/faq-img.avif') }}" loading="lazy" alt="FAQs" class="img-parallax"/>
                            <div class="img-wrap"></div>
                        </div>
                        <div class="heading_number scroll-into-view">
                            <div class="text-6xl">{{ $sec->section_number }}</div>
                            <div>{{ $sec->section_label }}</div>
                        </div>
                    </div>
                    <div class="faq_layout">
                        <div class="text-5xl scroll-into-view">{{ $sec->title }}</div>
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

    {{-- CUSTOM DYNAMIC SECTION BUILDER BLOCK --}}
    @else
    <section class="section_success bg-default">
        <div class="padding-section-small"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="heading-success">
                    <div class="heading_number scroll-into-view">
                        <div class="text-6xl">{{ $sec->section_number }}</div>
                        <div>{{ $sec->section_label }}</div>
                    </div>
                    <div class="max-heading is-49rem">
                        <div class="text-5xl scroll-into-view">{{ $sec->title }}</div>
                        @if($sec->subtitle)
                        <div class="spacer-large"></div>
                        <div class="text-color-secondary scroll-into-view">{{ $sec->subtitle }}</div>
                        @endif
                        @if($sec->content)
                        <div class="spacer-large"></div>
                        <div class="w-richtext scroll-into-view">{!! $sec->content !!}</div>
                        @endif
                    </div>
                </div>
                @if($sec->image_primary)
                <div class="spacer">
                    <div STYLE="height:2.25rem" class="spacer-desktop"></div>
                    <div STYLE="height:2.25rem" class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
                <div class="success_img img-appear">
                    <img src="{{ asset($sec->image_primary) }}" loading="lazy" alt="{{ $sec->title }}" class="img-parallax"/>
                    <div class="img-wrap"></div>
                </div>
                @endif
            </div>
        </div>
        <div class="padding-section-small"></div>
    </section>
    @endif
@endforeach

@include('frontend.partials.bottom-cta')
@endsection
