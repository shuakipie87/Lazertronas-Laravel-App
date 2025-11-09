@extends('site.layout')

@section('content')

    <div class="page text-center">

        @if (Session::get('message'))
            <p class="alert alert-success">{{ Session::get('message') }}</p>
            <p>
                <a href="{{ $customerPages['index']->category_link }}" data-toggle="modal" data-target="#customerMenuLogin"
                   class="btn mt-5 btn-red btn-big" >
                    Prisijungti
                </a>
            </p>
        @elseif (Session::get('error'))
            <p class="alert alert-danger ">{{ Session::get('error') }}</p>
        @elseif (isset($error))
            <p class="alert alert-danger">{{ $error }}</p>
        @else

            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {!! Form::open(array('action' => 'Frontend\CustomerController@resetStore')) !!}
            {!! Form::hidden('reset_token', $reset_token) !!}
            {!! Form::hidden('email', $email) !!}

            <div class="d-table ml-auto mr-auto">
                <div class="d-table-row">
                    <div class="d-table-cell">
                        {!! Form::label('', 'Naujas slaptažodis*', ['class'=>'control-label']) !!}
                    </div>
                    <div class="d-table-cell">
                        {!! Form::password('password', ['class'=>'form-control']) !!}
{{--                        @if ($errors->has('password'))--}}
{{--                            <span class="invalid-feedback d-block" role="alert">--}}
{{--												{{ $errors->first('password') }}--}}
{{--											</span>--}}
{{--                        @endif--}}
                    </div>
                </div>
                <div class="d-table-row">
                    <div class="d-table-cell">
                        {!! Form::label('', 'Pakartoti naują slaptažodį*', ['class'=>'control-label']) !!}
                    </div>
                    <div class="d-table-cell">
                        {!! Form::password('password2', ['class'=>'form-control']) !!}
{{--                        @if ($errors->has('password2'))--}}
{{--                            <span class="invalid-feedback d-block" role="alert">--}}
{{--												{{ $errors->first('password2') }}--}}
{{--											</span>--}}
{{--                        @endif--}}
                    </div>
                </div>

            </div>

            <div class="form-buttons">
                {!! Form::submit(trans('admin.submit'), ['class'=>'btn mt-5 btn-red btn-big']) !!}
            </div>
            {!! Form::close() !!}


        @endif

    </div>


@endsection 