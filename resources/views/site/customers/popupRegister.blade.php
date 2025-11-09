<?php
$popupName = 'customerMenuRegister';
$popupContent = 'customerMenuRegisterContent';
?>
@extends('site.customers.popupLayout')

@section('customerMenuRegisterContent')

    <h4 class="register-h4">
        @svg('user-plus.svg', 'REgistracija')
        REgistracija
    </h4>
    {!! Form::open(array('action' => 'Frontend\CustomerController@registerStore')) !!}
        <div class="alert alert-danger" style="display:none" data-popup-login-error></div>
        <?php $registerPopup = TRUE; ?>
        {!! Form::hidden('ajax', 2) !!}
    @include('admin/customers/form')
    {!! Form::close() !!}

@endsection