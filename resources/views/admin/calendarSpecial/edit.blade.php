@extends('admin.layout')

@section('content')

    <div class="col-md-6 col-md-offset-3">
        <h1>{{ trans('admin.edit') }} šventinę dieną</h1>
        @include('errors/list')
        {!! Form::model($item, ['method' => 'PATCH', 'action' => ['CalendarSpecialPricesController@update', $item->item_time], 'files' => true]) !!}
        @include('admin/calendarSpecial/form')
        {!! Form::close() !!}
    </div>

@endsection