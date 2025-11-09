<?php
$popupName = 'newAffiliateConfirm';
$popupContent = 'newAffiliateConfirmContent';
?>
@extends('site.customers.popupLayout')

@section('newAffiliateConfirmContent')

    <h4>
        @svg('no-loyalty.svg', 'Nedalyvauja')
        Ar sutinkate?
    </h4>
    Paspaudus, jog norite ir sutinkate dalyvauti lojalumo programoje, Jums bus sugeneruota individuali partnerystės nuoroda, kurią pasidalinę su draugais, galėsite pradėti kaupti savo lojalumo taškus bei nuolaidas ir panaudoti ateities rezervacijoms.
    <div class="text-center">
        <a href="{{ action('Frontend\CustomerController@createAffiliate') }}" class="btn btn-green">Taip</a>
        <a href="#close" class="btn btn-red" data-dismiss="modal">Ne</a>
    </div>
@endsection