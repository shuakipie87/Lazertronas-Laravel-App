<tr>
    <td>{{ $item->id }}</td>
    <td>
        @for($i=1;$i<$level;$i++)
            <span class="btn-xs"><i class="glyphicon glyphicon-plus" style="color:#ACACAC"></i></span> &nbsp;
        @endfor
        {{ $item->name }}
    </td>
    <td><a href="{{ $item->link }}" target="_blank">{{ Request::root() }}{{ $item->link }}</a></td>
    <td>@if($item->hide==1) {{ trans('admin.yes') }} @endif</td>
    <td>
        @if ($level>=$maxLevel or $item->admin==1)
            <span class="btn btn-blank"><i class="glyphicon glyphicon-plus"></i></span>
        @else
            <a href="{{ action("CategoryController@create", $item->id) }}" class="btn btn-warning"
               title="{{ trans('admin.create_subcat') }}"><i class="glyphicon glyphicon-plus"></i></a>
        @endif
        <a href="{{ action("CategoryController@edit", $item->id) }}" class="btn btn-info" title="{{ trans('admin.edit') }}"><i
                    class="glyphicon glyphicon-pencil"></i></a>
        @if($item->admin==1)
            <span class="btn btn-blank"> X </span>
        @else
            {!! Form::model($item, ['method' => 'DELETE', 'action' => ['CategoryController@destroy', $item->id],
            'class'=>'del-form', 'onclick'=>"return confirm('".trans('admin.remove_confirm')."')", 'title'=>trans('admin.remove')]) !!}
            {!! Form::submit(' X ', ['class'=>'btn btn-danger']) !!}
            {!! Form::close() !!}
        @endif
        @if ($item->priority>1 and $item->admin==0)
            <a href="{{  action("CategoryController@up", $item->id) }}" class="btn btn-info" title="{{ trans('admin.up') }}"><i
                        class="glyphicon glyphicon-arrow-up"></i></a>
        @else
            <span class="btn btn-blank"><i class="glyphicon glyphicon-arrow-up"></i></span>
        @endif
            <?php $priority = new \App\Priority(\App\Category::where('parent_id', $item->parent_id)->where('admin', $item->admin), $item); ?>
        @if ($priority->isMaxPriority())
            <span class="btn btn-blank"><i class="glyphicon glyphicon-arrow-down"></i></span>
        @else
            <a href="{{ action("CategoryController@down", $item->id) }}" class="btn btn-info" title="{{ trans('admin.down') }}">
                <i class="glyphicon glyphicon-arrow-down"></i>
            </a>
        @endif
    </td>
</tr>