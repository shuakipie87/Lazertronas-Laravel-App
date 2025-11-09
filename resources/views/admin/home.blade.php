@extends('admin.layout')

@section('content')

    <div class="col-md-6 col-md-offset-3">
        <h2>{{ trans('admin.login') }}</h2>
        @if (session('error'))
            <p class="alert alert-danger">{{ session('error') }}</p>
        @endif
        @include('errors/list')
        {!! Form::open(array('action' => 'AdminController@login')) !!}

        {!! Form::label(trans('admin.email'), '', ['class'=>'control-label']) !!}
        {!! Form::email('email', @$email, ['class'=>'form-control']) !!}<br/>

        {!! Form::label(trans('admin.password'), '', ['class'=>'control-label']) !!}
        {!! Form::password('password', ['class'=>'form-control']) !!}<br/>

        {!! Form::submit(trans('admin.login'), ['class'=>'btn btn-info']) !!}


        {!! Form::close() !!}
    </div>

@endsection 