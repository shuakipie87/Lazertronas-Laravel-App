@extends('admin/layout')



@section('content')



    <h1 class="col-sm-10 col-xs-12 text-xs-center">Kambariai</h1>

    @if(Auth::guard('admin')->user() && Auth::guard('admin')->user()->id < 3)

        <div class="col-sm-2 col-xs-12 item-new">

            <a href="{{ action("CalendarController@create") }}" class="btn btn-success pull-right">

                <i class="glyphicon glyphicon-plus"></i> {{ trans('admin.create_new') }}

            </a>

        </div>

    @endif

    <div class="clearfix"></div><br/>



<div class="table-responsive table-calendars">

    <table class="table table-hover">

        <tr>

            <th>#</th>

            <th>Pavadinimas</th>

            <th>Miestas</th>

            <th>Adresas</th>

            <th>Telefonas</th>

            <th>El. paštas</th>

            <th>Kainos</th>

            <th>Reikia pusvalandžio</th>

            <th width="250"></th>

        </tr>

        @foreach($items as $item)



            <tr>

                <td>{{ $item->id }}</td>

                <td>{{ $item->name }}</td>

                <td>{{ $item->cityName }}</td>

                <td>{{ $item->address }}</td>

                <td>{{ $item->phone }}</td>

                <td>{{ $item->email }}</td>

                <td>

                    <details>

                        <summary>Kainos</summary>
                        @if($item->prices)
                        @foreach($item->prices as $price)

                            {{ $price->timeShort }} => {{ $price->price }}<br />

                        @endforeach
                        @endif
                    </details>

                </td>

                <td>{{ ($item->time_for_cleanup ==1)?'Taip':'' }}</td>
                <td>

                    <a href="{{ action("CalendarSpecialPricesController@index", $item->id) }}" class="btn btn-warning"

                       title="Šventinės dienos"><i class="glyphicon glyphicon-list-alt"></i></a>



                    <a href="{{ action("CalendarController@edit", $item->id) }}" class="btn btn-info"

                       title="{{ trans('admin.edit') }}"><i class="glyphicon glyphicon-pencil"></i></a>

                    {!! Form::model($item, ['method' => 'DELETE', 'action' => ['CalendarController@destroy', $item->id], 'class'=>'del-form',

                    'onclick'=>"return confirm('".trans('admin.remove_confirm')."')", 'title'=>trans('admin.remove')]) !!}

                    {!! Form::submit(' X ', ['class'=>'btn btn-danger']) !!}

                    {!! Form::close() !!}



                    <?php $priority = new \App\Priority(\App\Calendar::where('id', '>', 0), $item); ?>

                    @if ($priority->isMaxPriority())

                        <span class="btn btn-blank"><i class="glyphicon glyphicon-arrow-up"></i></span>

                    @else

                        <a href="{{  action("CalendarController@up", $item->id) }}" class="btn btn-info" title="{{ trans('admin.down') }}"><i

                                    class="glyphicon glyphicon-arrow-up"></i></a>

                    @endif

                    @if ($item->priority>1)

                        <a href="{{ action("CalendarController@down", $item->id) }}" class="btn btn-info" title="{{ trans('admin.up') }}">

                            <i class="glyphicon glyphicon-arrow-down"></i>

                        </a>

                    @else

                        <span class="btn btn-blank"><i class="glyphicon glyphicon-arrow-down"></i></span>

                    @endif

                </td>

            </tr>



        @endforeach

    </table>

</div>

    {!! $items->appends(['search' => Request::input('search')])->render() !!}

@endsection