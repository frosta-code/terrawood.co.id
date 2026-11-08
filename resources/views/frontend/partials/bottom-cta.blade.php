@if(!empty($bottomCta) && $bottomCta->is_visible)
@php
    $ctaExtra = $bottomCta->extra_json ?? [];
    $bgStyle = '';
    if (!empty($bottomCta->image_1) && $bottomCta->image_1 !== 'uploads/seed/contact-bg.avif') {
        $bgStyle = "background-image: url('" . asset($bottomCta->image_1) . "');";
    }
    $btn1Url = str_starts_with($bottomCta->button_url ?? '', 'http') ? $bottomCta->button_url : url($bottomCta->button_url ?: '/services');
    $btn2Url = str_starts_with($ctaExtra['card2_button_url'] ?? '', 'http') ? $ctaExtra['card2_button_url'] : url($ctaExtra['card2_button_url'] ?? '/contact/contact-v1');
@endphp
<section class="section_contact" @if($bgStyle) style="{{ $bgStyle }}" @endif>
    <div class="container-large">
        <div class="contact_layout">
            <div id="w-node-_44efdbd6-3e23-ecfc-984e-fb880a1a435a-0a1a4357" class="glass-card scroll-into-view">
                <div>
                    <div>{{ $bottomCta->section_label }}</div>
                    <div class="spacer-xlarge"></div>
                    <div class="h3">{!! $bottomCta->title !!}</div>
                </div>
                <a data-wf--button--variant="primary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $btn1Url }}" class="button w-inline-block">
                    <div class="button_content">
                        <div class="button-text">{{ $bottomCta->button_text }}</div>
                        <div class="button-text is-two">{{ $bottomCta->button_text }}</div>
                    </div>
                </a>
            </div>
            <div id="w-node-_44efdbd6-3e23-ecfc-984e-fb880a1a4365-0a1a4357" class="glass-card scroll-into-view">
                <div>
                    <div>{{ $ctaExtra['card2_label'] ?? $bottomCta->subtitle }}</div>
                    <div class="spacer-xlarge"></div>
                    <div class="h3">{!! $ctaExtra['card2_title'] ?? $bottomCta->description !!}</div>
                </div>
                <a data-wf--button--variant="primary" data-w-id="9220c8b3-d05b-d5a7-da55-7178f3ff5059" href="{{ $btn2Url }}" class="button w-inline-block">
                    <div class="button_content">
                        <div class="button-text">{{ $ctaExtra['card2_button_text'] ?? 'Get in touch' }}</div>
                        <div class="button-text is-two">{{ $ctaExtra['card2_button_text'] ?? 'Get in touch' }}</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endif
