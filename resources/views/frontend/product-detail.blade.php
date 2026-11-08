@php
    $useDetailScript = true;
    $wfCollection = '68e52bfcc873dfffdeea1913';
    $wfItemSlug = $product->slug;
    $pContent = $productsPage->content_json ?? [];
    $gallery = $product->gallery_images_json ?? [];
    $specs = $product->specifications_json ?? [];
@endphp
@extends('layouts.frontend')

@section('content')
<section class="section_projects-main bg-secondary">
    <div class="padding-global">
        <div class="container-large">
            <div class="text-align-center">
                <div class="max-heading is-49rem align-center">
                    <h1 hero="heading" class="text-6xl">{{ $product->detail_heading ?: $product->title }}</h1>
                </div>
                <div class="spacer-xlarge"></div>
                <div class="max-description is-37rem align-center">
                    <div hero="description">{{ $product->short_description }}</div>
                </div>
            </div>
            <div class="spacer">
                <div STYLE="padding-top:7.5%" class="spacer-desktop"></div>
                <div STYLE="padding-top:10%" class="spacer-tablet"></div>
                <div STYLE="height:2rem" class="spacer-mobile"></div>
            </div>
            <div class="project_hero-img img-appear">
                <img src="{{ asset($product->hero_image ?: $product->featured_image) }}" loading="lazy" alt="{{ $product->title }}" class="img-parallax"/>
                <div class="img-wrap is-secondary"></div>
            </div>
        </div>
    </div>
    <div class="padding-section-large"></div>
</section>

<section class="section_overview bg-default">
    <div class="padding-section-medium"></div>
    <div class="padding-global">
        <div class="container-large">
            <div class="overview_grid">
                <div class="overview_img img-appear">
                    <img src="{{ asset($product->overview_image ?: $product->featured_image) }}" loading="lazy" alt="{{ $product->title }}" class="img-parallax"/>
                    <div class="img-wrap"></div>
                </div>
                <div class="project_overview">
                    <div class="w-richtext">
                        {!! $product->full_description !!}
                        @if(!empty($specs))
                            <p>‍</p>
                            <h6>{{ ($currentLocale ?? 'id') === 'en' ? 'Specifications' : 'Spesifikasi' }}</h6>
                            <p>‍</p>
                            <ul role="list">
                                @foreach($specs as $sp)
                                    <li><strong>{{ $sp['label'] ?? '' }}:</strong> {{ $sp['value'] ?? '' }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="padding-section-medium"></div>
</section>

@if(!empty($gallery))
<section class="section_gallery bg-default">
    <div class="padding-section-medium"></div>
    <div class="padding-global">
        <div class="container-large">
            <div>
                @if(!empty($gallery[0]))
                <div image="project-one" class="gallery_img-one img-appear">
                    <img src="{{ asset($gallery[0]) }}" loading="lazy" alt="{{ $product->title }}" class="img-parallax"/>
                    <div class="img-wrap"></div>
                </div>
                @endif
                @if(count($gallery) > 1)
                <div class="spacer">
                    <div STYLE="padding-top:11%" class="spacer-desktop"></div>
                    <div STYLE="padding-top:9.5%" class="spacer-tablet"></div>
                    <div STYLE="height:2rem " class="spacer-mobile"></div>
                </div>
                <div class="project_gallery">
                    @foreach(array_slice($gallery, 1) as $gIdx => $gImg)
                    <div image="{{ $gIdx % 2 === 0 ? 'project-two' : 'project-three' }}" class="{{ $gIdx % 2 === 0 ? 'gallery_img-two' : 'gallery_img-three' }} img-appear">
                        <img src="{{ asset($gImg) }}" loading="lazy" alt="{{ $product->title }}" class="img-parallax"/>
                        <div class="img-wrap"></div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="padding-section-medium"></div>
</section>
@endif

<section class="section_jobs bg-secondary">
    <div class="padding-section-large"></div>
    <div class="padding-global">
        <div class="container-large">
            <div class="projects_heading">
                <div class="max-heading is-52rem">
                    <h2 class="h3 scroll-into-view">{{ $pContent['detail_jobs_heading'] ?? 'Expert guidance and solutions for your project stages' }}</h2>
                </div>
                <div class="max-description is-32rem">
                    <div class="scroll-into-view">{{ $pContent['detail_jobs_description'] ?? 'Discover our featured works showcasing our expertise and passion in every project. Let these stories inspire your next venture!' }}</div>
                </div>
                <div class="scroll-into-view">
                    <a data-wf--button--variant="secondary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ url($pContent['detail_jobs_button_url'] ?? '/projects') }}" class="button w-variant-9b956ad1-e1ab-3767-71a4-2055c0538792 w-inline-block">
                        <div class="button_content">
                            <div class="button-text">{{ $pContent['detail_jobs_button_text'] ?? 'Learn More' }}</div>
                            <div class="button-text is-two">{{ $pContent['detail_jobs_button_text'] ?? 'Learn More' }}</div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="spacer">
                <div STYLE="padding-top:7.5%" class="spacer-desktop"></div>
                <div STYLE="padding-top:7.5%" class="spacer-tablet"></div>
                <div STYLE="height:2rem" class="spacer-mobile"></div>
            </div>
            <div class="w-dyn-list">
                <div role="list" class="projects_grid w-dyn-items">
                    @foreach($relatedProducts as $rel)
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{ url('/projects/' . $rel->slug) }}" class="project-wrapper w-inline-block {{ $rel->id === $product->id ? 'w--current' : '' }}">
                            <div class="project_blog-img scroll-into-view">
                                <img src="{{ asset($rel->featured_image ?: $rel->home_card_image) }}" loading="lazy" alt="{{ $rel->title }}" class="img-parallax"/>
                            </div>
                            <div class="spacer-medium"></div>
                            <div class="scroll-into-view">
                                <div>{{ $rel->title }}</div>
                            </div>
                            <div class="spacer-medium"></div>
                            <div class="scroll-into-view">
                                <div class="project_info">
                                    <div class="text-color-secondary">{{ $rel->location_label ?: 'Location' }}</div>
                                    <div class="text-color-primary">{{ $rel->location_text }}</div>
                                </div>
                                <div class="spacer-large"></div>
                                <div class="project_info">
                                    <div class="text-color-secondary">{{ $rel->work_type_label ?: 'Type of Work:' }}</div>
                                    <div class="text-color-primary">{{ $rel->work_type_text ?: ($rel->category->name ?? 'Residencial') }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="padding-section-large"></div>
</section>

@include('frontend.partials.bottom-cta')
@endsection
