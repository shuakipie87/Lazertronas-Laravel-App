@extends('admin/layout')

@section('content')

    <h1 class="col-sm-3 text-xs-center" style="font-size:26px;">Registruoti klientai</h1>
    {!! Form::open(array('method' => 'get', 'action' => 'CustomerController@index', 'class'=>'text-center col-sm-9 item-new')) !!}
    <div class="col-sm-4 col-xs-12">
        {!! Form::text('search', Request::input('search'), ['class'=>'form-control', 'placeholder'=>'Vardas, El. paštas']) !!}
    </div>
    <div class="col-sm-3 col-xs-12 p-0" style="position: relative;top: -20px;">
		<small>Registracijos data</small><br />
        {!! Form::text('data_from', Request::input('data_from'), ['class'=>'datepicker form-control', 'placeholder'=>'Nuo', 'style'=>'width:85px;display: inline-block', 'autocomplete' => 'off']) !!}
        {!! Form::text('data_to', Request::input('data_to'), ['class'=>'datepicker form-control', 'placeholder'=>'Iki', 'style'=>'width:85px;display: inline-block', 'autocomplete' => 'off']) !!}
    </div>
    <div class="col-sm-3 col-xs-12 p-0" style="position: relative;top: -20px;">
		<small>Balansas</small><br />
        {!! Form::number('balance_from', Request::input('balance_from'), ['class'=>'form-control', 'placeholder'=>'Nuo', 'style'=>'width:70px;display: inline-block']) !!}
        {!! Form::number('balance_to', Request::input('balance_to'), ['class'=>'form-control', 'placeholder'=>'Iki', 'style'=>'width:70px;display: inline-block']) !!}
    </div>
    <div class="col-sm-2 col-xs-12 pl-0 text-left text-xs-center">
        {!! Form::submit('Paieška', ['class'=>'btn btn-info']) !!}
        @if(count(Request::all()) > 0)
            <a href="{{ action("CustomerController@index") }}" class="btn btn-default">Išvalyti</a>
        @endif
    </div>
    {!! Form::close() !!}
    <div class="clearfix"></div><br/>

    <div class="table-responsive">
        <table class="table table-hover">
            <tr>
                <th>#</th>
                <th>Klientas</th>
                <th>El. paštas</th>
                <th>Telefonas</th>
                <th>Lojalumo programa</th>
                <th>Balansas</th>
                <th>Naujienos</th>
                <th width="200"></th>
            </tr>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }} {{ $item->surname }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->phone }}</td>
                    <td>{{ ($item->activeAffiliate)?'Taip':'' }}</td>
                    <td>@if($item->activeAffiliate) {{ $item->affiliateMoney }}@endif</td>
                    <td>{{ ($item->newsletter==1)?'Taip':'' }}</td>
                    <td>
                        <a href="{{ action("CustomerController@show", $item->id) }}" class="btn btn-info"
                           title="Redaguoti"><i class="glyphicon glyphicon-eye-open"></i></a>
                        {!! Form::model($item, ['method' => 'DELETE', 'action' => ['CustomerController@destroy', $item->id], 'class'=>'del-form', 'onclick'=>"return confirm('Ar tikrai norite ištrinti?')", 'title'=>'Ištrinti']) !!}
                        {!! Form::submit(' X ', ['class'=>'btn btn-danger']) !!}
                        {!! Form::close() !!}
                    </td>
                </tr>

            @endforeach
        </table>
    </div>

    {!! $items->appends(['search' => Request::input('search'), 'balance_from' => Request::input('balance_from'), 'balance_to' => Request::input('balance_to')])->render() !!}
@endsection 