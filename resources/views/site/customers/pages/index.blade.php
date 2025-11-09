@extends('site.layout')

@section('content')

    <div class="page text-center page-customer">
        <div class="row row-parts">
            <div class="col col-sm-6 col-12">
                <h2>Naujas vartotojas</h2>
                <a href="{{ $customerPages['register']->category_link }}"
                   class="btn btn-red btn-big">{{ $customerPages['register']->name }}</a>
            </div>
            <div class="col col-sm-6 col-12">
                <h2>Prisijungti</h2>
                @if (Session::get('error'))
                    <p class="alert alert-danger">{{ Session::get('error') }}</p>
                @endif
                @include('errors/list')
                {!! Form::open(array('action' => 'Frontend\CustomerController@loginStore')) !!}
                @include('site.customers.login')
                {!! Form::close() !!}
                <br/><br/>
            </div>
        </div>
    </div>


@endsection 