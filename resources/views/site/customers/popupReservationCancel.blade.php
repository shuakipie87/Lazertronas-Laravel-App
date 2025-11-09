<?php
$popupName = 'customerReservationCancel';
$popupContent = 'customerReservationCancelContent';
?>
@extends('site.customers.popupLayout')

@section('customerReservationCancelContent')

    <h4>
        @svg('mano-rezervacijos.svg', 'mano-rezervacijos')
        Atšaukti rezervaciją
    </h4>

    {!! Form::open(array('action' => 'Frontend\CustomerController@reservationCancel')) !!}
        {!! Form::hidden('reservaion_id', '') !!}
        <p class="text-left">Būsime dėkingi, jei nurodysite rezervacijos atšaukimo priežastį:</p>
        <div class="input-label">
            <label>Jūsų tekstas:</label>
            {!! Form::textarea('cancel_comment', @$cancel_comment, ['class'=>'form-control', 'rows'=>'3']) !!}
        </div>
        {!! Form::submit('ATŠAUKTI REZERVACIJĄ', ['class'=>'btn btn-red']) !!}
    {!! Form::close() !!}

@endsection