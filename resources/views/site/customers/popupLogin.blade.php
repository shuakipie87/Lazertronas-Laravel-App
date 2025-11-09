<?php
$popupName = 'customerMenuLogin';
$popupContent = 'customerMenuLoginContent';
?>
@extends('site.customers.popupLayout')

@section('customerMenuLoginContent')

    <h4>
        @svg('user.svg', 'Prisijungimas')
        Prisijungimas
    </h4>
    {!! Form::open(array('action' => 'Frontend\CustomerController@loginStore')) !!}
        <div class="alert alert-danger" style="display:none" data-popup-login-error></div>
        <?php $loginPopup = TRUE; ?>
        {!! Form::hidden('ajax', 2) !!}
        @include('site.customers.login')
    {!! Form::close() !!}

@endsection