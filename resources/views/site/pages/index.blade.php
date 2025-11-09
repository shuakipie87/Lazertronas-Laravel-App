@extends('site.layout')

@section('content')
    <article class="width">

        @if($page->id == 102)


            <div class="text p-3" style="background: rgba(255,255,255,0.8)">{!! trans('db.rules.html') !!}</div>
        @else
        <h1 class="h1">{{ $page->name }}</h1>

        <div class="text">{!! $page->body !!}</div>

        @if($page->id == 3)
            <br />

            <div class="contactForm">
                <h3>{{ trans('db.contactForm') }}</h3>
                @if (Session::get('contactMessage'))
                    <p class="alert alert-success">{{ trans('db.contactSuccess') }}</p>
                @else
                    @include('errors/list')
                    {!! Form::open(array('action' => 'Frontend\IndexController@contact', 'files' => true)) !!}

                    {!! Form::label('Vardas*', '', ['class'=>'control-label']) !!}
                    {!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br />

                    {!! Form::label('El. paštas*', '', ['class'=>'control-label']) !!}
                    {!! Form::text('email', @$email, ['class'=>'form-control']) !!}<br />

                    {!! Form::label('Žinutė*', '', ['class'=>'control-label']) !!}
                    {!! Form::textarea('message', @$message, ['class'=>'form-control']) !!}<br />

                    {!! Form::submit('Siųsti', ['class'=>'btn btn-primary btn-pink btn-lg']) !!}
                    {!! Form::close() !!}
                @endif
            </div>

        @endif

            @endif
    </article>

@endsection 