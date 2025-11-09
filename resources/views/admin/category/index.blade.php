@extends('admin/layout')

@section('content')

    <h1 class="pull-left">{{ trans('admin.categories') }}</h1>
    <a href="{{ action("CategoryController@create", 0) }}" class="btn btn-success pull-right">
        <i class="glyphicon glyphicon-plus"></i> {{ trans('admin.create_new') }}
    </a>

    <div class="clearfix"></div><br/>


    <table class="table table-hover">
        <tr>
            <th>ID</th>
            <th>{{ trans('admin.title') }}</th>
            <th>{{ trans('admin.link') }}</th>
            <th>{{ trans('admin.hide') }}</th>
            <th width="250"></th>
        </tr>
        @foreach($items as $item)

            @include('admin/category/one', [$item, 'level'=>1])

                @foreach($categoryHelper->getSubmenu($item->id, true) as $item2)

                    @include('admin/category/one', ['item'=>$item2, 'level'=>2])

                    @foreach($categoryHelper->getSubmenu($item2->id, true) as $item3)

                        @include('admin/category/one', ['item'=>$item3, 'level'=>3])

                        @foreach($categoryHelper->getSubmenu($item3->id, true) as $item4)

                            @include('admin/category/one', ['item'=>$item4, 'level'=>4])

                        @endforeach

                    @endforeach

                @endforeach

        @endforeach

        @foreach($adminItems as $item)
            @include('admin/category/one', [$item, 'level'=>1])

            @foreach($categoryHelper->getSubmenu($item->id, true, true) as $item2)

                @include('admin/category/one', ['item'=>$item2, 'level'=>2])

            @endforeach

        @endforeach

    </table>

@endsection 