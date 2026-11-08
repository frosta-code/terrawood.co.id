@extends('layouts.frontend')

@section('content')
@php
    $content = $page->content_json ?? [];
@endphp
<section class="section_projects-main bg-primary">
    <div class="padding-global">
        <div class="container-large">
            <div class="text-align-center">
                <div class="max-heading is-64rem align-center">
                    <h1 hero="heading" class="text-6xl text-color-on-primary">{{ $content['hero_heading'] ?? 'This collection features some of our best work' }}</h1>
                </div>
                <div class="spacer-xlarge"></div>
                <div class="max-description is-37rem align-center">
                    <div hero="description" class="text-color-subtle">{{ $content['hero_description'] ?? 'We are passionate about creating inspiring, captivating and long-lasting spaces that adapt. aptivating and long-lasting spaces that adapt.' }}</div>
                </div>
            </div>
            <div class="spacer">
                <div STYLE="height:6.25rem" class="spacer-desktop"></div>
                <div STYLE="height:4.25rem" class="spacer-tablet"></div>
                <div STYLE="height:2rem" class="spacer-mobile"></div>
            </div>
            <div class="w-dyn-list">
                <div role="list" class="projects_grid w-dyn-items">
                    @foreach($products as $prod)
                    <div role="listitem" class="scroll-into-view w-dyn-item">
                        <a data-wf--project-card--variant="base" href="{{ url('/projects/' . $prod->slug) }}" class="project-wrapper w-inline-block">
                            <div class="project_blog-img scroll-into-view">
                                <img loading="lazy" src="{{ asset($prod->featured_image ?: $prod->home_card_image) }}" alt="{{ $prod->title }}" class="img-parallax"/>
                            </div>
                            <div class="spacer-medium"></div>
                            <div class="scroll-into-view">
                                <div>{{ $prod->title }}</div>
                            </div>
                            <div class="spacer-medium"></div>
                            <div class="scroll-into-view">
                                <div class="project_info">
                                    <div class="text-color-subtle">{{ $prod->location_label ?: 'Location' }}</div>
                                    <div class="text-color-on-primary">{{ $prod->location_text }}</div>
                                </div>
                                <div class="spacer-large"></div>
                                <div class="project_info">
                                    <div class="text-color-subtle">{{ $prod->work_type_label ?: 'Type of Work:' }}</div>
                                    <div class="text-color-on-primary">{{ $prod->work_type_text ?: ($prod->category->name ?? 'Residencial') }}</div>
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
