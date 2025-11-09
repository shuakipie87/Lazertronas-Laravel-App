@extends('admin.layout')

@section('content')

    <div class="col-md-6 col-md-offset-3">
        <h1>{{ trans('admin.edit') }}</h1>
        @include('errors/list')
        {!! Form::model($item, ['method' => 'PATCH', 'action' => ['ReservationController@update', $item->id], 'files' => true]) !!}
        @include('admin/reservation/form')
        {!! Form::close() !!}
    </div>

@endsection