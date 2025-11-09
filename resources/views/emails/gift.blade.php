@component('mail::layout')
{{-- Header --}}
@slot('header')
@component('mail::header', ['url' => config('app.url')])
    <img src="{{ config('app.url') }}/images/logo.png" alt="{!! strip_tags(App\Setting::find(1)->body) !!}">
@endcomponent
@endslot

{!! $body !!}

@component('mail::panel', ['color' => 'black'])Dovanų kuponas: <b>{{ $order->total }} Eur</b>@endcomponent
@component('mail::panel')Vardas, pavardė: <b>{{ $order->name }}</b>@endcomponent
@component('mail::panel')Tel.: <b>{{ $order->phone }}</b>@endcomponent
@component('mail::panel')El. paštas: <b> {{ $order->email }} </b>@endcomponent
@component('mail::panel')Pastabos, komentarai:<br/> <b>{{ $order->comment }}</b>@endcomponent


{{-- Footer --}}
@slot('footer')
@component('mail::footer')
    {!! App\Setting::find(2)->body !!}
@endcomponent
@endslot

@endcomponent
