@extends('admin/layout')

@section('content')

    <div class="col-md-6 col-md-offset-3">
        <h1>{{ trans('admin.create_new') }} šventinę dieną</h1>
        @include('errors/list')
        {!! Form::open(array('action' => ['CalendarSpecialPricesController@store'], 'files' => true)) !!}
        @include('admin/calendarSpecial/form')
        {!! Form::close() !!}
    </div>

@endsection