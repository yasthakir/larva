@extends('frontend::layouts.user')

@section('title')
    {{ __('Create Ads') }}
@endsection

@section('content')
<div class="ads-area">
    @include('frontend::user.ads.include.__step')
    <form action="{{ route('user.my.ads.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row gy-30">
            <div class="col-xxl-12">
                <div class="site-card">
                    <div class="site-card-header">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                            <h3 class="site-card-title mb-0">@yield('title')</h3>
                            <a class="site-btn black-btn" href="{{ route('user.my.ads.index') }}">
                                <i class="icon-receipt-2"></i> {{ __('My Ads List') }}
                            </a>
                        </div>
                    </div>
                    <div class="create-ads">
                        <div class="row gy-25">
                            <div class="col-xxl-12">
                                <div class="single-input">
                                    <label class="input-label">{{ __('Ads Title') }}<span>*</span></label>
                                    <div class="input-field">
                                        <input type="text" class="box-input" name="title" value="{{ old('title') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-6">
                                <div class="single-input">
                                    <label class="input-label">{{ __('Ads Type') }}<span>*</span></label>
                                    <div class="input-select">
                                        <select name="type" id="adsType">
                                            <option value="link">{{ __('Link/URL') }}</option>
                                            <option value="image">{{ __('Banner/Image') }}</option>
                                            <option value="script">{{ __('Script/Code') }}</option>
                                            <option value="youtube">{{ __('YouTube Embed Link') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Ads Type Fields --}}
                            <div class="col-xxl-6" id="typeValueField">
                                <div class="single-input d-none" id="field-link">
                                    <label class="input-label">{{ __('URL/Link') }}<span>*</span></label>
                                    <div class="input-field">
                                        <input type="text" class="box-input" name="link">
                                    </div>
                                </div>

                                <div class="single-input d-none" id="field-youtube">
                                    <label class="input-label">{{ __('YouTube Embed Link') }}<span>*</span></label>
                                    <div class="input-field">
                                        <input type="text" class="box-input" name="youtube">
                                    </div>
                                </div>

                                <div class="single-input d-none" id="field-script">
                                    <label class="input-label">{{ __('Script/Code') }}<span>*</span></label>
                                    <div class="input-field">
                                        <textarea name="script" class="box-input"></textarea>
                                    </div>
                                </div>

                                <div class="single-input d-none" id="field-image">
                                    <label class="input-label">{{ __('Image/Banner') }}<span>*</span></label>
                                    <div class="upload-custom-file without-image">
                                        <input type="file" name="image" id="adsImage" accept=".gif,.jpg,.png" onchange="showCloseButton(event)">
                                        <label for="adsImage">
                                            <img class="upload-icon" src="{{ asset('global/materials/upload.svg') }}" alt="">
                                            <span>{{ __('Upload Image/Banner') }}</span>
                                        </label>
                                    </div>
                                    <button type="button" class="upload-thumb-close" onclick="removeUploadedFile(this)" style="display:none;">
                                        <i class="icon-close-circle"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-xxl-6">
                                <div class="single-input">
                                    <label class="input-label">{{ __('Duration') }}<span>*</span></label>
                                    <div class="input-field input-group">
                                        <input type="number" name="duration" value="{{ old('duration') }}">
                                        <span class="input-group-text">{{ __('Seconds') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-6">
                                <div class="single-input">
                                    <label class="input-label">{{ __('Max Show Limit') }}<span>*</span></label>
                                    <div class="input-field">
                                        <input type="number" class="box-input" name="max_show_limit" value="{{ old('max_show_limit') }}">
                                        <div class="text-content">
                                            <p class="note">{{ __('Note') }}: {{ $currencySymbol }}<span id="adsPrice"></span> {{ __('is charged per ad.') }}</p>
                                            <p class="note">{{ __('Total Charge') }} : {{ $currencySymbol }} <span class="total-charge">0</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Schedule --}}
                            <div class="col-xxl-12">
                                <div class="add-schedule-wrapper">
                                    <div class="add-schedule-top">
                                        <div class="content">
                                            <p class="description">{{ __('Add Schedule (Optional)') }}</p>
                                            <button id="add-more" class="site-btn primary-btn btn-xxs" type="button">
                                                <i class="icon-add-circle"></i>{{ __('Add') }}
                                            </button>
                                        </div>
                                    </div>
                                    <div id="schedule-items" class="add-schedule-item"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xxl-12">
                <div class="input-btn-wrap">
                    <button class="input-btn btn-primary"><i class="icon-arrow-right-2"></i>{{ __('Submit') }}</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script src="{{ asset('frontend/default/js/jquery.timepicker.min.js') }}"></script>
<script>
"use strict";

function removeUploadedFile(button) {
    const wrapper = button.previousElementSibling;
    const input = wrapper.querySelector('input[type="file"]');
    const label = wrapper.querySelector('label');

    input.value = '';
    label.innerHTML = '<img class="upload-icon" src="{{ asset('global/materials/upload.svg') }}" alt=""> <span>{{ __('Upload Image/Banner') }}</span>';
    button.style.display = 'none';
}

function showCloseButton(event) {
    const button = event.target.closest('.upload-custom-file').nextElementSibling;
    button.style.display = 'block';
}

$('#adsType').change(function() {
    visibilityField($(this).val());
});

const linkAdsPrice = @json(setting('link_ads_price','fee'));
const scriptAdsPrice = @json(setting('script_ads_price','fee'));
const imageAdsPrice = @json(setting('image_ads_price','fee'));
const youtubeAdsPrice = @json(setting('youtube_ads_price','fee'));

let adsPrice = 0;
visibilityField($('#adsType').val());

function visibilityField(selectedType) {
    $('#typeValueField input, #typeValueField textarea').prop('disabled', true); // disable all
    $('#typeValueField > div').addClass('d-none'); // hide all

    const field = $('#field-' + selectedType);
    field.removeClass('d-none');
    field.find('input, textarea').prop('disabled', false); // enable only current
}


$('input[name=max_show_limit]').on('keyup', function() {
    $('.total-charge').text(adsPrice * $(this).val());
});

// Schedule
let counter = 1;
function addScheduleItem() {
    const newScheduleItem = $(`
        <div class="add-schedule-inputs">
            <div class="single-input">
                <div class="input-select">
                    <select name="schedules[${counter}][day]">
                        <option value="saturday">{{ __('Saturday') }}</option>
                        <option value="sunday">{{ __('Sunday') }}</option>
                        <option value="monday">{{ __('Monday') }}</option>
                        <option value="tuesday">{{ __('Tuesday') }}</option>
                        <option value="wednesday">{{ __('Wednesday') }}</option>
                        <option value="thursday">{{ __('Thursday') }}</option>
                        <option value="friday">{{ __('Friday') }}</option>
                    </select>
                </div>
            </div>
            <div class="single-input">
                <div class="input-field">
                    <input type="text" class="timepicker" placeholder="{{ __('Start time') }}" name="schedules[${counter}][start_time]">
                    <i class="icon-clock icon"></i>
                </div>
            </div>
            <div class="single-input">
                <div class="input-field">
                    <input type="text" class="timepicker" placeholder="{{ __('End time') }}" name="schedules[${counter}][end_time]">
                    <i class="icon-clock icon"></i>
                </div>
            </div>
            <div class="action-btn-inner">
                <button type="button" class="add-action-close"><i class="icon-close-circle"></i></button>
            </div>
        </div>
    `);

    $('#schedule-items').append(newScheduleItem);
    newScheduleItem.find('select').niceSelect();
    newScheduleItem.find('.timepicker').timepicker({ timeFormat: "h:mm p" });
    counter++;
}

$('#schedule-items').on('click', '.add-action-close', function () {
    $(this).closest('.add-schedule-inputs').remove();
});

$('#add-more').click(function () {
    addScheduleItem();
});

$('.input-select select').niceSelect();
$('.timepicker').timepicker({ timeFormat: "h:mm p" });

</script>
@endpush
