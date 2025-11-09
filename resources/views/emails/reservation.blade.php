@component('mail::layout')
{{-- Header --}}
@slot('header')
@component('mail::header', ['url' => config('app.url')])
    <img src="{{ config('app.url') }}/images/logo.png" alt="{!! strip_tags((App\Setting::find(1))?App\Setting::find(1)->body:'') !!}">
@endcomponent
@endslot

{!! $body !!}

@if($order->status == \App\Reservation::STATUS_CANCELED)
@component('mail::panel', ['color' => 'red'])Rezervacija atšaukta.@endcomponent
@component('mail::panel')Atšaukimo data: <b>{{ $order->cancel_data }}</b>@endcomponent
@component('mail::panel')Atšaukimo komentaras:<br /> <b>{{ $order->cancel_comment }}</b>@endcomponent
<br />
@endif

@component('mail::panel', ['color' => 'black'])Data: <b>{{ $order->InfoDataString }}, {{ $order->InfoTimeString }}.
   <small> Poilsio zona iki: {{ $order->PlusTime }} </small></b>@endcomponent 
@component('mail::panel', ['color' => 'green'])Vieta: <b>{{ $order->CalendarName }}, {{ $order->calendar->address }}</b>@endcomponent
@component('mail::panel', ['color' => 'red'])Kaina: <b>{{ $order->total }} EUR</b>@endcomponent

@component('mail::panel')Jūsų vardas, pavardė: <b>{{ $order->name }}</b>@endcomponent
@component('mail::panel')Tel.: <b>{{ $order->phone }}</b>@endcomponent
@component('mail::panel')El. paštas: <b> {{ $order->email }} </b>@endcomponent
@component('mail::panel')Jūsų pastabos, komentarai:<br /> <b>{{ $order->comment }}</b>@endcomponent
@component('mail::panel')Nuolaidų kupono kodas: <b>{{ (!empty($order->discount))?$order->discount:'nenaudojamas' }}</b>@endcomponent

@if($order->status != \App\Reservation::STATUS_CANCELED)
@component('mail::button', ['url' => config('app.url').$order->CancelLink, 'color' => 'cancel'])
    ATŠAUKTI REZERVACIJĄ
@endcomponent
@endif

<b>TRUMPA ATMINTINĖ</b><br />
<br />

<?php
    $players = 10;
    if ($order->calendar_id == 4 || $order->calendar_id == 9 || $order->calendar_id == 12) {
        $players = 12;
    } elseif ($order->calendar_id == 10) {
        $players = 8;
    } elseif ($order->calendar_id == 11) {
        $players = 20;
    }
?>
{!! str_replace('[players]', $players, (App\Setting::find(11))?App\Setting::find(11)->body:'') !!}

{{-- Footer --}}
@slot('footer')
@component('mail::footer')
    {!! (App\Setting::find(2))?App\Setting::find(2)->body:'' !!}
@endcomponent
@endslot

@endcomponent
