@extends('admin/layout')

@section('content')

    <h1 class="col-sm-10 text-xs-center">Nuolaidos</h1>
    <div class="col-sm-2 text-right item-new">
        <a href="{{ action("DiscountController@create") }}" class="btn btn-success pull-right">
            <i class="glyphicon glyphicon-plus"></i> {{ trans('admin.create_new') }}
        </a>
    </div>
    <div class="clearfix"></div><br/>

    <div class="table-responsive">
    <table class="table table-hover">
        <tr>
            <th>#</th>
            <th>Nuolaidos kodas</th>
            <th>Dydis</th>
            <th>Panaudojimo dienos</th>
            <th>Panaudojimų skaičius</th>
            <th>Jau panaudota</th>
            <th>Gailioja nuo</th>
            <th>Gailioja iki</th>
            <th>Statusas</th>
            <th width="100"></th>
        </tr>
        @foreach($items as $item)

            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->code }}</td>
                <td>{{ $item->size }} Eur</td>
                <td>{{ (!$item->weekdaysArray)?'':implode('-dienis, ', $item->weekdaysArray).'-dienis' }}</td>
                <td>{{ $item->count_max }}</td>
                <td>{{ $item->count_now }}</td>
                <td>{{ $item->active_from }}</td>
                <td>{{ $item->active_to }}</td>
                <td>{{ ($item->status==1)?'Neaktyvus':'Aktyvus' }}</td>
                <td>
                    <a href="{{ action("DiscountController@edit", $item->id) }}" class="btn btn-info"
                       title="{{ trans('admin.edit') }}"><i class="glyphicon glyphicon-pencil"></i></a>
                    {!! Form::model($item, ['method' => 'DELETE', 'action' => ['DiscountController@destroy', $item->id], 'class'=>'del-form',
                    'onclick'=>"return confirm('".trans('admin.remove_confirm')."')", 'title'=>trans('admin.remove')]) !!}
                    {!! Form::submit(' X ', ['class'=>'btn btn-danger']) !!}
                    {!! Form::close() !!}
                </td>
            </tr>

        @endforeach
    </table>
    </div>
    {!! $items->appends(['search' => Request::input('search')])->render() !!}
@endsection 