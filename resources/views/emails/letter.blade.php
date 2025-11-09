@component('mail::layout')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            <img src="{{ config('app.url') }}/images/logo.png" alt="{!! strip_tags((App\Setting::find(1))?App\Setting::find(1)->body:'') !!}">
        @endcomponent
    @endslot

    {!! $body !!}

@if(!empty($btnLink))
@component('mail::button', ['url' => $btnLink])
    &nbsp; {{ $btn }} &nbsp;
@endcomponent
@endif

    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            {!! (App\Setting::find(2))?App\Setting::find(2)->body:'' !!}
        @endcomponent
    @endslot

@endcomponent
