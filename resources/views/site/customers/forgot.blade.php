@extends('site.layout')

@section('content')

    <div class="page text-center">

        @if (Session::get('message'))
            <p class="alert alert-success ">{{ Session::get('message') }}</p>
            <p><a href="{{ $customerPages['index']->category_link }}" class="btn mt-5 btn-red btn-big">Prisijungti</a>
            </p>
        @else
            <div class="text-left mb-5">
                {!! trans('db.forgotText') !!}
            </div>
            @if (count($errors) > 0)
                <div class="alert alert-danger ">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {!! Form::open(array('action' => 'Frontend\CustomerController@reminderStore')) !!}


            {!! Form::label('', 'El. paštas*', ['class'=>'control-label']) !!}
            {!! Form::email('email', @$email, ['class'=>'form-control']) !!}<br/>

            {!! Form::submit('Siųsti', ['class'=>'btn mt-5 btn-red btn-big']) !!}

            {!! Form::close() !!}

        @endif

    </div>


@endsection 