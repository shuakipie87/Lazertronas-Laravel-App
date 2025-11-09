<?php
$popupName = 'affiliateNew';
$popupContent = 'affiliateNewContent';
?>
@extends('site.customers.popupLayout')

@section('affiliateNewContent')

    <h4>
        @svg('phone-sms.svg', 'Rezervacija')
        Rezervacija
    </h4>
    Pasirinkite norimą žaidimui vietą, datą ir laiką. Nuolaida bus automatiškai pritaikyta.

@endsection