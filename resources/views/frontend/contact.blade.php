@php
    $useDetailScript = ($activeVariant ?? 'v1') === 'v2';
@endphp
@extends('layouts.frontend')

@section('content')
@if(($activeVariant ?? 'v1') === 'v2')
<section class="section_form bg-default">
    <div class="padding-global">
        <div class="container-large">
            <div class="text-align-center">
                <div class="max-heading is-44rem align-center">
                    <h1 hero="heading">{{ $content['heading'] ?? 'Connect with us for your next project' }}</h1>
                </div>
                <div class="spacer-xlarge"></div>
                <div class="max-description is-44rem align-center">
                    <div hero="description">{{ $content['description'] ?? 'You can contact us through the form below, or give us a call during our office hours, Monday to Friday, from 9:00 AM to 7:00 PM. Let’s work together to bring your ideas to life!' }}</div>
                </div>
            </div>
            <div class="spacer">
                <div STYLE="padding-top:11.5%" class="spacer-desktop"></div>
                <div STYLE="padding-top:11.5%" class="spacer-tablet"></div>
                <div STYLE="padding-top:15%" class="spacer-mobile"></div>
            </div>
            <div class="max_form">
                <div class="form_block w-form">
                    <form id="contact-form-terrawood" action="{{ route('contact.submit') }}" method="POST" class="form_element">
                        @csrf
                        <input class="form_input on-light scroll-into-view w-node-_1b13cfcc-cde1-307f-e305-3b75a0248864-3b4fc403 w-input" maxlength="256" name="name" placeholder="{{ $content['placeholder_name'] ?? 'Your full name' }}" type="text" required/>
                        <input class="form_input on-light scroll-into-view w-node-_1b13cfcc-cde1-307f-e305-3b75a0248865-3b4fc403 w-input" maxlength="256" name="email" placeholder="{{ $content['placeholder_email'] ?? 'Email address' }}" type="email" required/>
                        <input class="form_input on-light scroll-into-view w-node-_1b13cfcc-cde1-307f-e305-3b75a0248866-3b4fc403 w-input" maxlength="256" name="phone" placeholder="{{ $content['placeholder_phone'] ?? 'Phone number' }}" type="tel"/>
                        <textarea placeholder="{{ $content['placeholder_message'] ?? 'Project information' }}" maxlength="5000" name="message" class="form_input is-text-area on-light scroll-into-view w-node-_1b13cfcc-cde1-307f-e305-3b75a0248867-3b4fc403 w-input" required></textarea>
                        <div>
                            <input type="submit" data-wait="{{ $content['wait_text'] ?? 'Please wait...' }}" class="button is-form-submit is-dark scroll-into-view w-button" value="{{ $content['submit_button_text'] ?? 'Send a messages' }}"/>
                        </div>
                    </form>
                    <div id="form-done-msg" class="w-form-done" @if(session('contact_success')) style="display:block;" @endif>
                        <div>{{ $content['success_message'] ?? 'Thank you! Your submission has been received!' }}</div>
                    </div>
                    <div id="form-fail-msg" class="w-form-fail" @if($errors->any()) style="display:block;" @endif>
                        <div>{{ $content['error_message'] ?? 'Oops! Something went wrong while submitting the form.' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="padding-section-medium"></div>
</section>

@elseif(($activeVariant ?? 'v1') === 'v3')
<section class="section_contact">
    <div class="padding-global">
        <div class="container-large">
            <div class="form_layout">
                <div class="contact_container">
                    <h1 hero="heading" class="text-5xl">{{ $content['heading'] ?? 'Connect with us for your next project' }}</h1>
                    <div class="form_block w-form">
                        <form id="contact-form-terrawood" action="{{ route('contact.submit') }}" method="POST" class="form_element">
                            @csrf
                            <input class="form_input on-dark scroll-into-view w-node-_800e466d-fabe-df01-92f8-cd4e10cc1fb8-1d5c3c03 w-input" maxlength="256" name="name" placeholder="{{ $content['placeholder_name'] ?? 'Your full name' }}" type="text" required/>
                            <input class="form_input on-dark scroll-into-view w-node-_800e466d-fabe-df01-92f8-cd4e10cc1fb9-1d5c3c03 w-input" maxlength="256" name="email" placeholder="{{ $content['placeholder_email'] ?? 'Email address' }}" type="email" required/>
                            <input class="form_input on-dark scroll-into-view w-node-_800e466d-fabe-df01-92f8-cd4e10cc1fba-1d5c3c03 w-input" maxlength="256" name="phone" placeholder="{{ $content['placeholder_phone'] ?? 'Phone number' }}" type="tel"/>
                            <textarea placeholder="{{ $content['placeholder_message'] ?? 'Project information' }}" maxlength="5000" name="message" class="form_input is-text-area on-dark scroll-into-view w-node-_800e466d-fabe-df01-92f8-cd4e10cc1fbb-1d5c3c03 w-input" required></textarea>
                            <div>
                                <input type="submit" data-wait="{{ $content['wait_text'] ?? 'Please wait...' }}" class="button is-form-submit scroll-into-view w-button" value="{{ $content['submit_button_text'] ?? 'Send a messages' }}"/>
                            </div>
                        </form>
                        <div id="form-done-msg" class="w-form-done" @if(session('contact_success')) style="display:block;" @endif>
                            <div>{{ $content['success_message'] ?? 'Thank you! Your submission has been received!' }}</div>
                        </div>
                        <div id="form-fail-msg" class="w-form-fail" @if($errors->any()) style="display:block;" @endif>
                            <div>{{ $content['error_message'] ?? 'Oops! Something went wrong while submitting the form.' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@else
{{-- DEFAULT V1: 2-COLUMN LAYOUT (Left: Heading/Info, Right: Form) --}}
<section class="section_form bg-primary">
    <div class="padding-global">
        <div class="container-large">
            <div class="form_container">
                <div class="contact_heading">
                    <h1 hero="heading" class="h2">{{ $content['heading'] ?? 'Connect with us for your next project' }}</h1>
                    <div class="overflow-hidden">
                        <div hero="description" class="text-color-subtle">{{ $content['description'] ?? 'You can contact us through the form below, or give us a call during our office hours, Monday to Friday, from 9:00 AM to 7:00 PM. Let’s work together to bring your ideas to life!' }}</div>
                    </div>
                    @if(!empty($content['show_contact_details']))
                    <div class="scroll-into-view" style="margin-top:2rem; display:flex; flex-direction:column; gap:0.75rem; color:rgba(255,255,255,0.85);">
                        @if(!empty($settings['company_address']))
                            <div><strong>Address:</strong> {{ $settings['company_address'] }}</div>
                        @endif
                        @if(!empty($settings['company_email']))
                            <div><strong>Email:</strong> {{ $settings['company_email'] }}</div>
                        @endif
                        @if(!empty($settings['company_phone']))
                            <div><strong>Phone:</strong> {{ $settings['company_phone'] }}</div>
                        @endif
                    </div>
                    @endif
                </div>
                <div class="contact_form">
                    <div class="form_block w-form">
                        <form id="contact-form-terrawood" action="{{ route('contact.submit') }}" method="POST" class="form_element">
                            @csrf
                            <input class="form_input on-dark scroll-into-view w-node-_12728617-664f-fcbd-397c-249dfcaf3fc2-96080a90 w-input" maxlength="256" name="name" placeholder="{{ $content['placeholder_name'] ?? 'Your full name' }}" type="text" required/>
                            <input class="form_input on-dark scroll-into-view w-node-a9e3114a-893f-fec5-3886-07b6dde4b5e4-96080a90 w-input" maxlength="256" name="email" placeholder="{{ $content['placeholder_email'] ?? 'Email address' }}" type="email" required/>
                            <input class="form_input on-dark scroll-into-view w-node-_4b62ae70-d2ce-fc9b-79c7-9519cbab92af-96080a90 w-input" maxlength="256" name="phone" placeholder="{{ $content['placeholder_phone'] ?? 'Phone number' }}" type="tel"/>
                            <textarea placeholder="{{ $content['placeholder_message'] ?? 'Project information' }}" maxlength="5000" name="message" class="form_input is-text-area on-dark scroll-into-view w-node-_2e302109-113d-437c-e534-54f51807c790-96080a90 w-input" required></textarea>
                            <div>
                                <input type="submit" data-wait="{{ $content['wait_text'] ?? 'Please wait...' }}" class="button is-form-submit scroll-into-view w-button" value="{{ $content['submit_button_text'] ?? 'Send a messages' }}"/>
                            </div>
                        </form>
                        <div id="form-done-msg" class="w-form-done" @if(session('contact_success')) style="display:block;" @endif>
                            <div>{{ $content['success_message'] ?? 'Thank you! Your submission has been received!' }}</div>
                        </div>
                        <div id="form-fail-msg" class="w-form-fail" @if($errors->any()) style="display:block;" @endif>
                            <div>{{ $content['error_message'] ?? 'Oops! Something went wrong while submitting the form.' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="padding-section-medium"></div>
</section>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contact-form-terrawood');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const btn = form.querySelector('input[type="submit"]');
        const origText = btn ? btn.value : '';
        if (btn) btn.value = btn.getAttribute('data-wait') || 'Please wait...';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: new FormData(form)
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                form.style.display = 'none';
                document.getElementById('form-done-msg').style.display = 'block';
                document.getElementById('form-fail-msg').style.display = 'none';
            } else {
                if (btn) btn.value = origText;
                document.getElementById('form-fail-msg').style.display = 'block';
            }
        })
        .catch(() => {
            if (btn) btn.value = origText;
            document.getElementById('form-fail-msg').style.display = 'block';
        });
    }, true);
});
</script>
@endpush
@endsection
