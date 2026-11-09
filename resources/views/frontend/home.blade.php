@extends('layouts.frontend')

@section('content')
@foreach($sections as $sec)
    @php $extra = $sec->extra_json ?? []; @endphp

    {{-- 00. HERO SECTION --}}
    @if($sec->section_key === 'hero')
    @php
        $heroBtnUrl = str_starts_with($sec->button_url ?? '', 'http') ? $sec->button_url : url($sec->button_url ?: '/contact/contact-v1');
        $customHeroBg = (!empty($sec->image_1) && $sec->image_1 !== 'uploads/seed/home1-hero-bg.avif')
            ? "background-image: url('" . asset($sec->image_1) . "');"
            : '';
    @endphp
    <section class="section_home">
        <div class="padding-global is-home-one">
            <div class="container-large is-portrait">
                <div animation="zoom" class="text-align-center">
                    <div class="max-heading is-49rem align-center">
                        <h1 hero="heading">{{ $sec->title }}</h1>
                    </div>
                    <div class="spacer-large"></div>
                    <div class="max-description is-38rem align-center">
                        <div hero="description">{!! $sec->description !!}</div>
                    </div>
                    <div class="spacer-huge"></div>
                    <div hero="button" class="button-wrapper is-center">
                        <a data-wf--button--variant="primary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $heroBtnUrl }}" class="button w-inline-block">
                            <div class="button_content">
                                <div class="button-text">{{ $sec->button_text }}</div>
                                <div class="button-text is-two">{{ $sec->button_text }}</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="spacer">
                    <div STYLE="padding-top:45%" class="spacer-desktop"></div>
                    <div STYLE="padding-top:45%" class="spacer-tablet"></div>
                    <div STYLE="padding-top:45%" class="spacer-mobile"></div>
                </div>
                <div hero="stats" class="home_bottom">
                    @foreach($heroStats as $idx => $stat)
                        <div @if($idx === 0) id="w-node-d44ad6ad-3449-72fd-b52d-17c6d8228f79-556330e9" @elseif($idx === 2) id="w-node-d44ad6ad-3449-72fd-b52d-17c6d8228f85-556330e9" @endif class="text-align-center {{ $stat->css_class }}">
                            <div class="text-5xl">{{ $stat->stat_number }}</div>
                            <div class="spacer-small"></div>
                            <div class="text-color-subtle">{{ $stat->stat_label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div data-w-id="d44ad6ad-3449-72fd-b52d-17c6d8228f8b" style="-webkit-transform:translate3d(0, 0, 0) scale3d(1.5, 1.5, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 0, 0) scale3d(1.5, 1.5, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 0, 0) scale3d(1.5, 1.5, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 0, 0) scale3d(1.5, 1.5, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);filter:blur(100px);{{ $customHeroBg }}" class="home_one-bg"></div>
    </section>

    {{-- 01. ABOUT US (SNIPPET) --}}
    @elseif($sec->section_key === 'about_snippet')
    <section class="section_about bg-secondary">
        <div class="padding-global is-about">
            <div class="container-large">
                <div class="about_heading">
                    <div class="heading_number">
                        <div class="text-6xl">{{ $sec->section_number }}</div>
                        <div>{{ $sec->section_label }}</div>
                    </div>
                    <div class="max-description is-19rem">
                        <div class="text-color-secondary">{{ $sec->subtitle }}</div>
                    </div>
                </div>
                <div class="spacer">
                    <div STYLE="padding-top:5%" class="spacer-desktop"></div>
                    <div STYLE="padding-top:5%" class="spacer-tablet"></div>
                    <div STYLE="height:2rem" class="spacer-mobile"></div>
                </div>
                <div class="about_content">
                    <div class="max-heading is-26rem">
                        <h2 class="h3">{{ $sec->title }}</h2>
                    </div>
                    <div class="spacer">
                        <div STYLE="padding-top:10%" class="spacer-desktop"></div>
                        <div STYLE="padding-top:10%" class="spacer-tablet"></div>
                        <div STYLE="height:2rem" class="spacer-mobile"></div>
                    </div>
                    <div class="about_content-layout">
                        <div class="about_data is-left">
                            <div>{!! $sec->description !!}</div>
                            <div class="spacer-10vw">
                                <div class="img-appear">
                                    <div class="img-bg is-one">
                                        <img src="{{ asset($sec->image_1 ?: 'uploads/seed/about-img-01.avif') }}" loading="lazy" alt="{{ $extra['image_1_alt'] ?? $sec->image_1_caption }}" class="img-parallax"/>
                                        <div class="img-wrap is-secondary"></div>
                                    </div>
                                </div>
                                <div class="spacer-medium"></div>
                                <div class="text-color-dark">{{ $sec->image_1_caption }}</div>
                            </div>
                        </div>
                        <div class="about_data is-right">
                            <div>{!! $extra['right_description'] ?? '' !!}</div>
                            <div class="spacer-64vw">
                                <div data-w-id="d44ad6ad-3449-72fd-b52d-17c6d8228fae" class="img-bg is-two img-appear">
                                    <img src="{{ asset($sec->image_2 ?: 'uploads/seed/about-img-02.avif') }}" loading="lazy" style="-webkit-transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 0, 0) scale3d(1.4, 1.4, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0)" alt="{{ $extra['image_2_alt'] ?? $sec->image_2_caption }}" class="img-parallax"/>
                                    <div class="img-wrap is-secondary"></div>
                                </div>
                                <div class="spacer-medium"></div>
                                <div class="text-color-dark">{{ $sec->image_2_caption }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 02. OUR SUCCESS / MILESTONES --}}
    @elseif($sec->section_key === 'milestones')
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
                @if($sec->image_1)
                <div class="success_img img-appear">
                    <img src="{{ asset($sec->image_1) }}" loading="lazy" alt="{{ $sec->image_1_caption }}" class="img-parallax"/>
                    <div class="img-wrap"></div>
                </div>
                @endif
            </div>
        </div>
        <div class="padding-section-small"></div>
    </section>

    {{-- 03. FEATURED PRODUCTS / PROJECTS --}}
    @elseif($sec->section_key === 'featured_products')
    @php
        $projBtnUrl = str_starts_with($sec->button_url ?? '', 'http') ? $sec->button_url : url($sec->button_url ?: '/projects');
        $productPairs = $featuredProducts->values()->chunk(2);
        $slotClasses = ['is-one', 'is-two', 'is-three', 'is-four'];
    @endphp
    <section class="section_projects bg-primary">
        <div class="padding-section-small"></div>
        <div class="padding-global">
            <div class="container-large">
                <div>
                    <div class="heading-projects">
                        <div class="max-heading is-40rem">
                            <div class="text-5xl">{{ $sec->title }}</div>
                        </div>
                        <div class="heading_number is-projects scroll-into-view">
                            <div>{{ $sec->section_label }}</div>
                            <div class="text-6xl">{{ $sec->section_number }}</div>
                        </div>
                    </div>
                    <div class="spacer">
                        <div STYLE="height:4.5rem" class="spacer-desktop"></div>
                        <div STYLE="height:3.5rem" class="spacer-tablet"></div>
                        <div STYLE="height:2rem" class="spacer-mobile"></div>
                    </div>
                    {{-- 03. CTA & WOOD MATERIALS SHOWCASE (3 CATEGORY GROUPS) --}}
                    <div class="projects_materials_row">
                        @if(isset($woodMaterials) && $woodMaterials->isNotEmpty())
                        @php
                            $materialsTitle = $sec->extra_json['materials_title'] ?? 'Pilihan Material';
                            $materialGroups = [
                                'solid_wood' => [
                                    'label' => 'Solid Wood',
                                    'dot_color' => '#d4a373',
                                    'items' => $woodMaterials->filter(fn($m) => in_array($m->category, ['solid_wood', 'Solid Wood'], true))->values(),
                                    'speed' => '22s',
                                ],
                                'veneer' => [
                                    'label' => 'Veneer',
                                    'dot_color' => '#c2a68c',
                                    'items' => $woodMaterials->filter(fn($m) => in_array(strtolower($m->category), ['veneer', 'veneers'], true))->values(),
                                    'speed' => '26s',
                                    'reverse' => true,
                                ],
                                'engineering_wood' => [
                                    'label' => 'Engineering Wood',
                                    'dot_color' => '#8fa382',
                                    'items' => $woodMaterials->filter(fn($m) => in_array($m->category, ['engineering_wood', 'Engineering Wood'], true))->values(),
                                    'speed' => '24s',
                                ],
                            ];
                        @endphp
                        <div class="materials_showcase_col">
                            <div class="materials_marquee_header">
                                <span class="materials_marquee_dot"></span>
                                <h3 class="materials_marquee_title">{{ $materialsTitle }}</h3>
                            </div>

                            <div class="materials_groups_stack">
                                @foreach($materialGroups as $gKey => $group)
                                    @php
                                        $gItems = $group['items'];
                                        if ($gItems->isEmpty()) {
                                            continue;
                                        }
                                        $looped = $gItems->concat($gItems)->concat($gItems);
                                    @endphp
                                    <div class="material_group_block">
                                        <div class="material_group_header">
                                            <span class="material_group_pill" style="--dot-c: {{ $group['dot_color'] }};">
                                                <span class="material_group_dot"></span>
                                                {{ $group['label'] }}
                                            </span>
                                        </div>
                                        <div class="materials_marquee_shell">
                                            <div class="materials_marquee_track {{ !empty($group['reverse']) ? 'is-reverse' : '' }}" style="animation-duration: {{ $group['speed'] }};">
                                                @foreach($looped as $mat)
                                                <div class="material_cube_card" 
                                                     tabindex="0"
                                                     role="button"
                                                     onclick="openMaterialModal(this)"
                                                     onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openMaterialModal(this);}"
                                                     data-name="{{ $mat->name }}"
                                                     data-sub="{{ $mat->subtitle ?? '' }}"
                                                     data-cat="{{ $group['label'] }}"
                                                     data-color="{{ $group['dot_color'] }}"
                                                     data-img="{{ asset($mat->image) }}"
                                                     title="{{ $mat->name }} (Klik untuk preview besar)">
                                                    <div class="material_cube_box">
                                                        <img src="{{ asset($mat->image) }}" alt="{{ $mat->name }}" class="material_cube_img" loading="lazy">
                                                    </div>
                                                    <div class="material_glass_badge">
                                                        <div class="material_glass_name">{{ $mat->name }}</div>
                                                        @if($mat->subtitle)
                                                        <div class="material_glass_sub">{{ $mat->subtitle }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="projects_cta_custom">
                            <div class="max-description is-26rem">
                                <div>{!! $sec->description !!}</div>
                            </div>
                            <div class="scroll-into-view" style="margin-top: 1.5rem;">
                                <a data-wf--button--variant="primary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $projBtnUrl }}" class="button w-inline-block">
                                    <div class="button_content">
                                        <div class="button-text">{{ $sec->button_text }}</div>
                                        <div class="button-text is-two">{{ $sec->button_text }}</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    @php
                        $waPhone = $settings['wa_badge_phone'] ?? '+62 813-8565-5949';
                        $waDigits = preg_replace('/[^0-9]/', '', $waPhone);
                        if (str_starts_with($waDigits, '0')) {
                            $waDigits = '62' . substr($waDigits, 1);
                        }
                    @endphp

                    {{-- MATERIAL DETAIL PREVIEW MODAL --}}
                    <div id="materialModal" class="material_modal_backdrop" aria-hidden="true" style="display:none;">
                        <div class="material_modal_overlay" onclick="closeMaterialModal()"></div>
                        <div class="material_modal_dialog" role="dialog" aria-modal="true" aria-labelledby="matModalTitle">
                            <button type="button" class="material_modal_close" onclick="closeMaterialModal()" aria-label="{{ \App\Services\AutoTranslatorService::text('Tutup Preview') }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>

                            <div class="material_modal_body">
                                <div class="material_modal_img_col">
                                    <div class="material_modal_glow"></div>
                                    <img id="matModalImg" src="" alt="Preview Material" class="material_modal_img">
                                </div>
                                <div class="material_modal_info_col">
                                    <div class="material_modal_tag">
                                        <span id="matModalDot" class="material_group_dot"></span>
                                        <span id="matModalCat">SOLID WOOD</span>
                                    </div>
                                    <h3 id="matModalTitle" class="material_modal_title">Nama Material</h3>
                                    <div id="matModalSub" class="material_modal_subtitle">Keterangan Spesifikasi</div>

                                    <div class="material_modal_specs_box">
                                        <div class="mat_spec_row">
                                            <span class="mat_spec_k">{{ \App\Services\AutoTranslatorService::text('Standar Mutu') }}:</span>
                                            <span class="mat_spec_v">{{ \App\Services\AutoTranslatorService::text('Ekspor & Arsitektural') }}</span>
                                        </div>
                                        <div class="mat_spec_row">
                                            <span class="mat_spec_k">{{ \App\Services\AutoTranslatorService::text('Aplikasi') }}:</span>
                                            <span class="mat_spec_v">{{ \App\Services\AutoTranslatorService::text('Pintu, Kusen & Interior') }}</span>
                                        </div>
                                        <div class="mat_spec_row">
                                            <span class="mat_spec_k">{{ \App\Services\AutoTranslatorService::text('Presisi') }}:</span>
                                            <span class="mat_spec_v">{{ \App\Services\AutoTranslatorService::text('High Accuracy Engineering') }}</span>
                                        </div>
                                    </div>

                                    <div class="material_modal_cta">
                                        <a id="matModalWaBtn" href="#" target="_blank" rel="noopener noreferrer" class="material_modal_wa_link">
                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                                                <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
                                            </svg>
                                            <span>{{ \App\Services\AutoTranslatorService::text('Konsultasi Material Ini') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                             {{-- Slider controls: prev / next / indicators --}}
                             <button type="button" class="material_modal_nav is-prev" onclick="stepMaterialModal(-1)" aria-label="Sebelumnya">
                                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                             </button>
                             <button type="button" class="material_modal_nav is-next" onclick="stepMaterialModal(1)" aria-label="Berikutnya">
                                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                             </button>
                             <div class="material_modal_indicators">
                                 <div id="matModalDots" class="material_modal_dots"></div>
                                 <div id="matModalCounter" class="material_modal_counter"></div>
                             </div>
                        </div>
                    </div>

                    <style>
                    /* Section 03 Materials Showcase & CTA Row */
                    .projects_materials_row {
                        display: flex;
                        align-items: flex-start;
                        justify-content: space-between;
                        gap: 3rem;
                        width: 100%;
                        position: relative;
                        z-index: 5;
                    }
                    .materials_showcase_col {
                        flex: 1 1 54%;
                        max-width: 560px;
                        min-width: 0;
                        position: relative;
                    }
                    .materials_marquee_header {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        margin-bottom: 0.85rem;
                        padding-left: 4px;
                    }
                    .materials_marquee_dot {
                        display: inline-block;
                        width: 8px;
                        height: 8px;
                        border-radius: 50%;
                        background: #d4a373;
                        box-shadow: 0 0 10px rgba(212, 163, 115, 0.7);
                    }
                    .materials_marquee_title {
                        margin: 0;
                        font-family: inherit;
                        font-size: 1.25rem;
                        font-weight: 500;
                        letter-spacing: -0.01em;
                        color: rgba(255, 255, 255, 0.95);
                    }
                    .materials_groups_stack {
                        display: flex;
                        flex-direction: column;
                        gap: 0.85rem;
                    }
                    .material_group_block {
                        position: relative;
                    }
                    .material_group_header {
                        display: flex;
                        align-items: center;
                        margin-bottom: 2px;
                        padding-left: 4px;
                    }
                    .material_group_pill {
                        display: inline-flex;
                        align-items: center;
                        gap: 7px;
                        font-size: 11px;
                        font-weight: 600;
                        letter-spacing: 0.05em;
                        text-transform: uppercase;
                        color: rgba(255, 255, 255, 0.85);
                        background: rgba(255, 255, 255, 0.05);
                        border: 1px solid rgba(255, 255, 255, 0.1);
                        border-radius: 999px;
                        padding: 3px 10px;
                    }
                    .material_group_dot {
                        width: 6px;
                        height: 6px;
                        border-radius: 50%;
                        background: var(--dot-c, #d4a373);
                        box-shadow: 0 0 6px var(--dot-c, #d4a373);
                    }
                    .projects_cta_custom {
                        flex: 0 0 42%;
                        max-width: 440px;
                        display: flex;
                        flex-direction: column;
                        align-items: flex-start;
                        padding-top: 1.25rem;
                    }

                    /* Marquee Shell: fits ~5 items comfortably */
                    .materials_marquee_shell {
                        overflow: hidden;
                        position: relative;
                        width: 100%;
                        padding: 8px 0 24px 0;
                        mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
                        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
                    }

                    .materials_marquee_track {
                        display: flex;
                        align-items: center;
                        gap: 14px;
                        width: max-content;
                        animation: woodCubeMarquee 22s linear infinite;
                        will-change: transform;
                    }

                    .materials_marquee_shell:hover .materials_marquee_track {
                        animation-play-state: paused;
                    }

                    .materials_marquee_track:hover .material_cube_card:not(:hover) {
                        opacity: 0.4;
                        filter: grayscale(15%) blur(0.5px);
                        transition: all 0.3s ease;
                    }

                    .material_cube_card {
                        position: relative;
                        flex: 0 0 84px;
                        width: 84px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        cursor: pointer;
                        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease, filter 0.3s ease;
                        user-select: none;
                    }

                    .material_cube_card:hover {
                        transform: translateY(-6px) scale(1.1);
                        z-index: 20;
                    }

                    .material_cube_box {
                        width: 70px;
                        height: 70px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: transform 0.35s ease;
                    }

                    .material_cube_img {
                        width: 100%;
                        height: 100%;
                        object-fit: contain;
                        filter: drop-shadow(0 8px 14px rgba(0, 0, 0, 0.6));
                        transition: filter 0.35s ease;
                    }

                    .material_cube_card:hover .material_cube_img {
                        filter: drop-shadow(0 14px 22px rgba(0, 0, 0, 0.8)) brightness(1.08);
                    }

                    /* Glassmorphism Badge / Tooltip */
                    .material_glass_badge {
                        position: absolute;
                        bottom: -22px;
                        left: 50%;
                        transform: translateX(-50%) translateY(6px);
                        background: rgba(20, 24, 23, 0.75);
                        backdrop-filter: blur(14px) saturate(180%);
                        -webkit-backdrop-filter: blur(14px) saturate(180%);
                        border: 1px solid rgba(255, 255, 255, 0.22);
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6), inset 0 1px 1px rgba(255, 255, 255, 0.3);
                        border-radius: 8px;
                        padding: 5px 10px;
                        white-space: nowrap;
                        pointer-events: none;
                        opacity: 0;
                        visibility: hidden;
                        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                        text-align: center;
                        z-index: 30;
                    }

                    .material_cube_card:hover .material_glass_badge {
                        opacity: 1;
                        visibility: visible;
                        transform: translateX(-50%) translateY(0);
                    }

                    .material_glass_name {
                        color: #ffffff;
                        font-size: 11px;
                        font-weight: 600;
                        letter-spacing: 0.02em;
                        line-height: 1.2;
                    }

                    .material_glass_sub {
                        color: rgba(255, 255, 255, 0.7);
                        font-size: 9px;
                        font-weight: 400;
                        margin-top: 2px;
                    }

                    /* Infinite Marquee right to left */
                    @keyframes woodCubeMarquee {
                        0% {
                            transform: translateX(0);
                        }
                        100% {
                            transform: translateX(-33.3333%);
                        }
                    }

                    /* Infinite Marquee left to right (Reverse - Baris Veneer) */
                    .materials_marquee_track.is-reverse {
                        animation-name: woodCubeMarqueeReverse;
                    }

                    @keyframes woodCubeMarqueeReverse {
                        0% {
                            transform: translateX(-33.3333%);
                        }
                        100% {
                            transform: translateX(0);
                        }
                    }

                    /* Material Preview Modal Styles */
                    .material_modal_backdrop {
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100vw;
                        height: 100vh;
                        z-index: 999999;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        opacity: 0;
                        visibility: hidden;
                        transition: opacity 0.3s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                    }
                    .material_modal_backdrop.is-open {
                        opacity: 1;
                        visibility: visible;
                    }
                    .material_modal_overlay {
                        position: absolute;
                        inset: 0;
                        background: rgba(8, 10, 9, 0.78);
                        backdrop-filter: blur(16px);
                        -webkit-backdrop-filter: blur(16px);
                    }
                    .material_modal_dialog {
                        position: relative;
                        z-index: 2;
                        width: 92%;
                        max-width: 680px;
                        background: rgba(22, 26, 25, 0.94);
                        border: 1px solid rgba(255, 255, 255, 0.18);
                        border-radius: 20px;
                        box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.85), 0 0 40px rgba(212, 163, 115, 0.08);
                        padding: 2.25rem;
                        transform: scale(0.92) translateY(12px);
                        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
                    }
                    .material_modal_backdrop.is-open .material_modal_dialog {
                        transform: scale(1) translateY(0);
                    }
                    .material_modal_close {
                        position: absolute;
                        top: 18px;
                        right: 18px;
                        width: 36px;
                        height: 36px;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.08);
                        border: 1px solid rgba(255, 255, 255, 0.15);
                        color: #ffffff;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        transition: all 0.25s ease;
                        z-index: 10;
                    }
                    .material_modal_close:hover {
                        background: rgba(255, 255, 255, 0.2);
                        transform: rotate(90deg);
                    }
                    .material_modal_body {
                        display: flex;
                        align-items: center;
                        gap: 2.25rem;
                    }
                    .material_modal_img_col {
                        flex: 0 0 240px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        position: relative;
                        min-height: 220px;
                    }
                    .material_modal_glow {
                        position: absolute;
                        width: 170px;
                        height: 170px;
                        border-radius: 50%;
                        background: radial-gradient(circle, rgba(212, 163, 115, 0.25) 0%, transparent 70%);
                        filter: blur(20px);
                        pointer-events: none;
                    }
                    .material_modal_img {
                        position: relative;
                        width: 100%;
                        max-height: 220px;
                        object-fit: contain;
                        filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.85));
                        transition: transform 0.3s ease;
                    }
                    .material_modal_dialog:hover .material_modal_img {
                        transform: scale(1.04);
                    }
                    .material_modal_info_col {
                        flex: 1 1 auto;
                        display: flex;
                        flex-direction: column;
                        align-items: flex-start;
                    }
                    .material_modal_tag {
                        display: inline-flex;
                        align-items: center;
                        gap: 7px;
                        font-size: 11px;
                        font-weight: 600;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                        color: rgba(255, 255, 255, 0.8);
                        background: rgba(255, 255, 255, 0.05);
                        border: 1px solid rgba(255, 255, 255, 0.1);
                        border-radius: 999px;
                        padding: 3px 10px;
                        margin-bottom: 0.65rem;
                    }
                    .material_modal_title {
                        margin: 0 0 0.35rem 0;
                        font-family: inherit;
                        font-size: 1.5rem;
                        font-weight: 600;
                        letter-spacing: -0.01em;
                        color: #ffffff;
                        line-height: 1.25;
                    }
                    .material_modal_subtitle {
                        margin: 0 0 1.25rem 0;
                        font-size: 0.95rem;
                        color: rgba(255, 255, 255, 0.65);
                        line-height: 1.4;
                    }
                    .material_modal_specs_box {
                        width: 100%;
                        background: rgba(0, 0, 0, 0.3);
                        border: 1px solid rgba(255, 255, 255, 0.08);
                        border-radius: 10px;
                        padding: 0.85rem 1rem;
                        margin-bottom: 1.35rem;
                        display: flex;
                        flex-direction: column;
                        gap: 0.5rem;
                    }
                    .mat_spec_row {
                        display: flex;
                        justify-content: space-between;
                        font-size: 12px;
                        line-height: 1.4;
                    }
                    .mat_spec_k {
                        color: rgba(255, 255, 255, 0.55);
                    }
                    .mat_spec_v {
                        color: rgba(255, 255, 255, 0.9);
                        font-weight: 500;
                    }
                    .material_modal_wa_link {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        background: #16a34a;
                        color: #ffffff;
                        font-size: 13px;
                        font-weight: 600;
                        padding: 10px 18px;
                        border-radius: 999px;
                        text-decoration: none;
                        transition: all 0.25s ease;
                        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.35);
                    }
                    .material_modal_wa_link:hover {
                        background: #15803d;
                        transform: translateY(-2px);
                        box-shadow: 0 12px 24px rgba(22, 163, 74, 0.45);
                    }

                     /* Slider controls inside the preview modal */
                     .material_modal_nav {
                         position: absolute;
                         top: 50%;
                         width: 44px;
                         height: 44px;
                         margin-top: -22px;
                         border-radius: 50%;
                         background: rgba(22, 26, 25, 0.9);
                         border: 1px solid rgba(255, 255, 255, 0.18);
                         color: #ffffff;
                         display: flex;
                         align-items: center;
                         justify-content: center;
                         cursor: pointer;
                         transition: background 0.25s ease, transform 0.25s ease;
                         z-index: 10;
                     }
                     .material_modal_nav.is-prev { left: -60px; }
                     .material_modal_nav.is-next { right: -60px; }
                     .material_modal_nav:hover { background: rgba(255, 255, 255, 0.22); transform: scale(1.08); }
                     .material_modal_nav:active { transform: scale(0.95); }
                     .material_modal_indicators {
                         display: flex;
                         flex-direction: column;
                         align-items: center;
                         gap: 0.5rem;
                         margin-top: 1.5rem;
                     }
                     .material_modal_dots {
                         display: flex;
                         align-items: center;
                         justify-content: center;
                         gap: 7px;
                         flex-wrap: wrap;
                     }
                     .material_modal_dot {
                         width: 7px;
                         height: 7px;
                         padding: 0;
                         border: 0;
                         border-radius: 999px;
                         background: rgba(255, 255, 255, 0.25);
                         cursor: pointer;
                         transition: width 0.3s ease, background 0.3s ease;
                     }
                     .material_modal_dot:hover { background: rgba(255, 255, 255, 0.5); }
                     .material_modal_dot.is-active { width: 22px; background: #d4a373; }
                     .material_modal_counter {
                         font-size: 11px;
                         letter-spacing: 0.08em;
                         color: rgba(255, 255, 255, 0.5);
                     }
                     @media screen and (max-width: 860px) {
                         .material_modal_nav { width: 38px; height: 38px; margin-top: -19px; }
                         .material_modal_nav.is-prev { left: 8px; }
                         .material_modal_nav.is-next { right: 8px; }
                     }
                    @media screen and (max-width: 991px) {
                        .projects_materials_row {
                            flex-direction: column;
                            align-items: flex-start;
                            gap: 2rem;
                        }
                        .materials_showcase_col,
                        .projects_cta_custom {
                            max-width: 100%;
                            width: 100%;
                            flex: 1 1 100%;
                        }
                    }
                    @media screen and (max-width: 640px) {
                        .material_modal_dialog {
                            padding: 1.75rem 1.25rem;
                        }
                        .material_modal_body {
                            flex-direction: column;
                            gap: 1.25rem;
                            text-align: center;
                        }
                        .material_modal_img_col {
                            flex: 0 0 auto;
                            width: 100%;
                            min-height: 160px;
                        }
                        .material_modal_img {
                            max-height: 160px;
                        }
                        .material_modal_info_col {
                            align-items: center;
                        }
                        .material_modal_title {
                            font-size: 1.25rem;
                        }
                    }
                    @media screen and (max-width: 479px) {
                        .material_cube_card {
                            flex: 0 0 72px;
                            width: 72px;
                        }
                        .material_cube_box {
                            width: 58px;
                            height: 58px;
                        }
                    }
                    </style>

                    <script>
                     var matSlider = { list: [], index: 0, busy: false };

                     function collectMaterialGroup(card) {
                         var cat = card.getAttribute('data-cat') || '';
                         var seen = {};
                         var list = [];
                         document.querySelectorAll('.material_cube_card').forEach(function (el) {
                             if ((el.getAttribute('data-cat') || '') !== cat) return;
                             var key = el.getAttribute('data-name') || '';
                             if (seen[key]) return; // marquee track is duplicated 3x, keep unique
                             seen[key] = true;
                             list.push({
                                 name: key,
                                 sub: el.getAttribute('data-sub') || '',
                                 cat: cat,
                                 color: el.getAttribute('data-color') || '#d4a373',
                                 img: el.getAttribute('data-img') || ''
                             });
                         });
                         return list;
                     }

                     function renderMaterialSlide() {
                         var m = matSlider.list[matSlider.index];
                         if (!m) return;
                         var modalImg = document.getElementById('matModalImg');
                         var modalTitle = document.getElementById('matModalTitle');
                         var modalSub = document.getElementById('matModalSub');
                         var modalCat = document.getElementById('matModalCat');
                         var modalDot = document.getElementById('matModalDot');
                         var waBtn = document.getElementById('matModalWaBtn');

                         if (modalImg) modalImg.src = m.img;
                         if (modalTitle) modalTitle.textContent = m.name;
                         if (modalSub) modalSub.textContent = m.sub;
                         if (modalCat) modalCat.textContent = m.cat;
                         if (modalDot) {
                             modalDot.style.background = m.color;
                             modalDot.style.boxShadow = '0 0 8px ' + m.color;
                         }
                         if (waBtn) {
                             var waPhone = '{{ $waDigits }}';
                             var waText = encodeURIComponent('Halo Terrawood, saya tertarik dan ingin konsultasi mengenai material ' + m.name + ' (' + m.cat + ').');
                             waBtn.href = 'https://wa.me/' + waPhone + '?text=' + waText;
                         }

                         var dots = document.getElementById('matModalDots');
                         if (dots) {
                             Array.prototype.forEach.call(dots.children, function (d, i) {
                                 d.classList.toggle('is-active', i === matSlider.index);
                             });
                         }
                         var counter = document.getElementById('matModalCounter');
                         if (counter) counter.textContent = (matSlider.index + 1) + ' / ' + matSlider.list.length;
                     }

                     function buildMaterialDots() {
                         var dots = document.getElementById('matModalDots');
                         if (!dots) return;
                         dots.innerHTML = '';
                         matSlider.list.forEach(function (m, i) {
                             var b = document.createElement('button');
                             b.type = 'button';
                             b.className = 'material_modal_dot';
                             b.setAttribute('aria-label', m.name);
                             b.addEventListener('click', function () { goToMaterial(i); });
                             dots.appendChild(b);
                         });
                         var multi = matSlider.list.length > 1;
                         document.querySelectorAll('.material_modal_nav, .material_modal_indicators').forEach(function (el) {
                             el.style.display = multi ? '' : 'none';
                         });
                     }

                     function goToMaterial(target) {
                         var total = matSlider.list.length;
                         if (total < 2 || matSlider.busy || target === matSlider.index) return;
                         var dir = target > matSlider.index ? 1 : -1;
                         target = (target + total) % total;
                         var body = document.querySelector('.material_modal_body');
                         if (!body || !body.animate) {
                             matSlider.index = target;
                             renderMaterialSlide();
                             return;
                         }
                         matSlider.busy = true;
                         body.animate(
                             [{ opacity: 1, transform: 'translateX(0)' }, { opacity: 0, transform: 'translateX(' + (-dir * 40) + 'px)' }],
                             { duration: 160, easing: 'ease-in', fill: 'forwards' }
                         ).onfinish = function () {
                             matSlider.index = target;
                             renderMaterialSlide();
                             body.animate(
                                 [{ opacity: 0, transform: 'translateX(' + (dir * 40) + 'px)' }, { opacity: 1, transform: 'translateX(0)' }],
                                 { duration: 280, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }
                             ).onfinish = function () { matSlider.busy = false; };
                         };
                     }

                     function stepMaterialModal(delta) {
                         var total = matSlider.list.length;
                         if (total < 2) return;
                         var next = matSlider.index + delta;
                         if (next < 0) next = total - 1;
                         if (next >= total) next = 0;
                         // direction follows the button, even when wrapping around
                         var dir = delta > 0 ? 1 : -1;
                         if (matSlider.busy) return;
                         var body = document.querySelector('.material_modal_body');
                         if (!body || !body.animate) {
                             matSlider.index = next;
                             renderMaterialSlide();
                             return;
                         }
                         matSlider.busy = true;
                         body.animate(
                             [{ opacity: 1, transform: 'translateX(0)' }, { opacity: 0, transform: 'translateX(' + (-dir * 40) + 'px)' }],
                             { duration: 160, easing: 'ease-in', fill: 'forwards' }
                         ).onfinish = function () {
                             matSlider.index = next;
                             renderMaterialSlide();
                             body.animate(
                                 [{ opacity: 0, transform: 'translateX(' + (dir * 40) + 'px)' }, { opacity: 1, transform: 'translateX(0)' }],
                                 { duration: 280, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }
                             ).onfinish = function () { matSlider.busy = false; };
                         };
                     }

                     function openMaterialModal(card) {
                         if (!card) return;
                         var modal = document.getElementById('materialModal');

                         matSlider.list = collectMaterialGroup(card);
                         var name = card.getAttribute('data-name') || '';
                         matSlider.index = Math.max(0, matSlider.list.findIndex(function (m) { return m.name === name; }));
                         matSlider.busy = false;
                         buildMaterialDots();
                         renderMaterialSlide();

                         if (modal) {
                             modal.style.display = 'flex';
                             void modal.offsetWidth;
                             modal.classList.add('is-open');
                             modal.setAttribute('aria-hidden', 'false');
                             document.body.style.overflow = 'hidden';
                         }
                     }

                     function closeMaterialModal() {
                         var modal = document.getElementById('materialModal');
                         if (!modal) return;
                         modal.classList.remove('is-open');
                         modal.setAttribute('aria-hidden', 'true');
                         setTimeout(function() {
                             modal.style.display = 'none';
                             document.body.style.overflow = '';
                         }, 300);
                     }

                     document.addEventListener('keydown', function(e) {
                         var modal = document.getElementById('materialModal');
                         var isOpen = modal && modal.classList.contains('is-open');
                         if (e.key === 'Escape') {
                             closeMaterialModal();
                         } else if (isOpen && e.key === 'ArrowLeft') {
                             stepMaterialModal(-1);
                         } else if (isOpen && e.key === 'ArrowRight') {
                             stepMaterialModal(1);
                         }
                     });

                     // Swipe left / right on touch devices
                     (function () {
                         var dlg = document.querySelector('.material_modal_dialog');
                         if (!dlg) return;
                         var startX = null, startY = null;
                         dlg.addEventListener('touchstart', function (e) {
                             startX = e.touches[0].clientX;
                             startY = e.touches[0].clientY;
                         }, { passive: true });
                         dlg.addEventListener('touchend', function (e) {
                             if (startX === null) return;
                             var dx = e.changedTouches[0].clientX - startX;
                             var dy = e.changedTouches[0].clientY - startY;
                             startX = startY = null;
                             if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.3) {
                                 stepMaterialModal(dx < 0 ? 1 : -1);
                             }
                         }, { passive: true });
                     })();
                    </script>
                    <div class="spacer">
                        <div STYLE="height:4.5rem" class="spacer-desktop"></div>
                        <div STYLE="height:4.5rem" class="spacer-tablet"></div>
                        <div STYLE="height:2rem" class="spacer-mobile"></div>
                    </div>
                    <div class="projects_list">
                        @foreach($productPairs as $pairIndex => $pair)
                            @if($pairIndex > 0)
                            <div class="spacer">
                                <div STYLE="padding-top:8%" class="spacer-desktop"></div>
                                <div STYLE="padding-top:8%" class="spacer-tablet"></div>
                                <div STYLE="padding-top:8%" class="spacer-mobile"></div>
                            </div>
                            @endif
                            <div class="{{ $pairIndex % 2 === 0 ? 'projects_list-top' : 'project_list-bottom' }}">
                                @foreach($pair->values() as $inPairIdx => $prod)
                                    @php
                                        $globalIdx = ($pairIndex * 2) + $inPairIdx;
                                        $posClass = $slotClasses[$globalIdx % 4];
                                    @endphp
                                    <div class="projects_list-item {{ $posClass }} w-dyn-list">
                                        <div role="list" class="w-dyn-items">
                                            <div role="listitem" class="w-dyn-item">
                                                <div class="project_card">
                                                    <div class="project_img {{ $posClass }} img-appear">
                                                        <img src="{{ asset($prod->home_card_image ?: $prod->featured_image) }}" loading="lazy" alt="{{ $prod->title }}" class="img-parallax"/>
                                                        <div class="img-wrap is-dark"></div>
                                                    </div>
                                                    <div class="project_title scroll-into-view">
                                                        <div>{{ $prod->title }}</div>
                                                        <div class="clip">
                                                            <a href="{{ url('/projects/' . $prod->slug) }}" class="project_link">{{ $prod->view_link_text ?: 'View project' }}</a>
                                                            <div class="link-line"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="padding-section-small"></div>
    </section>

    {{-- 04. EVENTS --}}
    @elseif($sec->section_key === 'events')
    @php $eventItems = $extra['items'] ?? []; @endphp
    <section class="section_events bg-default">
        <div class="padding-global">
            <div class="container-large">
                <div class="event_layout">
                    <div class="event_layout-left">
                        <div class="heading_number is-events">
                            <div class="text-6xl">{{ $sec->section_number }}</div>
                            <div>{{ $sec->section_label }}</div>
                        </div>
                        <div class="max-heading is-34rem">
                            <h2 class="scroll-into-view">{{ $sec->title }}</h2>
                        </div>
                        <div class="section_event-description">
                            <div class="max-description is-25rem">
                                <div class="text-color-secondary scroll-into-view">{!! $sec->description !!}</div>
                            </div>
                            <div class="events_main-img img-appear">
                                <img src="{{ asset($sec->image_1 ?: 'uploads/seed/event-main-img.avif') }}" loading="lazy" alt="{{ $sec->title }}" class="img-parallax"/>
                                <div class="img-wrap"></div>
                            </div>
                        </div>
                        <div class="heading_number hide-mobile-landscape scroll-into-view">
                            <div class="text-6xl">{{ $sec->section_number }}</div>
                            <div>{{ $sec->section_label }}</div>
                        </div>
                    </div>
                    <div class="event_layout-right">
                        <div class="event_list">
                            @foreach($eventItems as $ev)
                            <div class="event_card">
                                <div class="event_order">
                                    <div class="number-wrapper">
                                        <div class="scroll-into-view">{{ $ev['number'] ?? '01' }}</div>
                                    </div>
                                    <div class="event_img img-appear">
                                        <img src="{{ asset($ev['image'] ?? 'uploads/seed/event-01.avif') }}" loading="lazy" alt="{{ $ev['title'] ?? '' }}" class="img-parallax"/>
                                        <div class="img-wrap is-event-light"></div>
                                    </div>
                                </div>
                                <div class="event_info scroll-into-view">
                                    <div>{{ $ev['title'] ?? '' }}</div>
                                    <div class="text-color-secondary">{{ $ev['date'] ?? '' }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if($sec->image_2)
                        <div class="event-corner-img img-appear">
                            <img src="{{ asset($sec->image_2) }}" loading="lazy" alt="" class="img-parallax"/>
                            <div class="img-wrap is-secondary"></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 05. FAQS SNIPPET --}}
    @elseif($sec->section_key === 'faqs')
    <section class="section_faq bg-default">
        <div class="padding-section-large"></div>
        <div class="padding-global">
            <div class="container-large">
                <div class="faq_grid">
                    <div class="faq_grid-left">
                        <div class="faq_img img-appear">
                            <img src="{{ asset($sec->image_1 ?: 'uploads/seed/faq-img.avif') }}" loading="lazy" alt="FAQs" class="img-parallax"/>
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
                            @foreach($featuredFaqs as $faqItem)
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

    {{-- 06. BOTTOM CTA (LET'S BEGIN) --}}
    @elseif($sec->section_key === 'bottom_cta')
        @include('frontend.partials.bottom-cta', ['bottomCta' => $sec])
    @endif
@endforeach
@endsection
