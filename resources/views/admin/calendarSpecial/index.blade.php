@extends('admin/layout')

@section('content')

    <h1 class="col-sm-10 col-xs-12 text-xs-center">Kalendoriaus "{{ $calendar->name }}" šventinės dienos</h1>
    <div class="col-sm-2 col-xs-12 text-right item-new">
        <a href="{{ action("CalendarSpecialPricesController@create", $calendar->id) }}" class="btn btn-success pull-right">
            <i class="glyphicon glyphicon-plus"></i> {{ trans('admin.create_new') }}
        </a>
    </div>
    <div class="clearfix"></div><br/>

    <div class="table-responsive">
    <table class="table table-hover">
        <tr>
            <th>#</th>
            <th>Data</th>
            <th>Komentaras</th>
            <th>Kainos</th>
            <th width="250"></th>
        </tr>
        @foreach($items as $item)

            <tr>
                <td></td>
                <td>{{ $item->dataByItemTime }}</td>
                <td>{{ $item->commentByItemTime }}</td>
                <td>
                    <details>
                        <summary>Kainos</summary>
                        @foreach($item->pricesByItemTime as $price)
                            {{ $price->timeShort }} => {{ $price->price }}<br />
                        @endforeach
                    </details>
                </td>
                <td>

                    <a href="{{ action("CalendarSpecialPricesController@edit", $item->item_time) }}" class="btn btn-info"
                       title="{{ trans('admin.edit') }}"><i class="glyphicon glyphicon-pencil"></i></a>
                    {!! Form::model($item, ['method' => 'DELETE', 'action' => ['CalendarSpecialPricesController@destroy', $item->item_time], 'class'=>'del-form',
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