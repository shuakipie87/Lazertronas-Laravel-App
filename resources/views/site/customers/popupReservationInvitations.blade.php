<?php
$popupName = 'customerReservationInvitations';
$popupContent = 'customerReservationInvitationsContent';
?>
@extends('site.customers.popupLayout')

@section('customerReservationInvitationsContent')

    <h4>
        @svg('phone-sms.svg', 'Siųsti kvietimus')
        Siųsti kvietimus
    </h4>

    <div id="customerReservationInvitationsView"></div>

@endsection