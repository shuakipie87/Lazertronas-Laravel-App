@extends('site.layout')

@section('content')

    <div class="page-menu">
        <?php $currentPage = 'index'; ?>
        @include('site.customers.menu')
    </div>
    <div class="page page-customer text-center page-profile">

        @if (Session::get('message'))
            <p class="alert alert-success">{{ Session::get('message') }}</p>
        @endif
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        {!! Form::model($item, ['action' => ['Frontend\CustomerController@profileStore', $item->id]]) !!}

        <div class="row row-parts">
            <div class="col col-md-6">
                <h2>Asmeniniai duomenys</h2>
                <?php $new_passowrd = true; $frontProfile = TRUE; ?>
                @include('admin/customers/form')
            </div>
        </div>

        {!! Form::close() !!}

    </div>




@endsection 