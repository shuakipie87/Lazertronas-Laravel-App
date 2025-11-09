@extends('admin/layout')

@section('content')

    <h1 class="col-sm-10 text-xs-center">{{ trans('admin.admins') }}</h1>
    <div class="col-sm-2 text-right item-new">
        <a href="{{ action("AdminController@create") }}" class="btn btn-success pull-right">
            <i class="glyphicon glyphicon-plus"></i> {{ trans('admin.create_new') }}
        </a>
    </div>
    <div class="clearfix"></div><br/>

    <div class="table-responsive">
    <table class="table table-hover">
        <tr>
            <th>#</th>
            <th>{{ trans('admin.name') }}</th>
            <th>{{ trans('admin.email') }}</th>
            <th width="100"></th>
        </tr>
        @foreach($items as $item)

            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>
                    <a href="{{ action("AdminController@edit", $item->id) }}" class="btn btn-info" title="{{ trans('admin.edit') }}"><i
                                class="glyphicon glyphicon-pencil"></i></a>
                    @if($item->id>1 and $item->id!=Auth::guard('admin')->user()->id)
                        {!! Form::model($item, ['method' => 'DELETE', 'action' => ['AdminController@destroy', $item->id],
                        'class'=>'del-form', 'onclick'=>"return confirm('".trans('admin.remove_confirm')."')", 'title'=>trans('admin.remove')]) !!}
                        {!! Form::submit(' X ', ['class'=>'btn btn-danger']) !!}
                        {!! Form::close() !!}
                    @endif
                </td>
            </tr>

        @endforeach
    </table>
    </div>

@endsection 