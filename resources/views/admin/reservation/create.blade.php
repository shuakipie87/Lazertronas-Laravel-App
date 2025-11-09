@extends('admin/layout')

@section('content')

    <div class="col-md-6 col-md-offset-3">
        <h1>{{ trans('admin.create_new') }}</h1>
        @include('errors/list')
        {!! Form::open(array('action' => ['ReservationController@store'], 'files' => true)) !!}
        @include('admin/reservation/form')
        {!! Form::close() !!}
    </div>

@endsection