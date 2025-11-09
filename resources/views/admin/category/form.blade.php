@include('admin/langs')

@if(isset($item) and $item->admin==1)
    {!! Form::hidden('hide', @$hide) !!}
@else
    {!! Form::checkbox('hide', 1, @$hide, ['class'=>'form-control radio']) !!}
    {!! Form::label(trans('admin.hide'), '', ['class'=>'control-label']) !!}
    <br/>
@endif

{!! Form::label(trans('admin.title').'*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control multi']) !!}<br/>

{!! Form::label(trans('admin.link').'*', '', ['class'=>'control-label', 'data-comment'=>trans('admin.link_info')]) !!}
{!! Form::text('slug', @$slug, ['class'=>'form-control multi']) !!}<br/>

@if(isset($item) and $item->admin==1)
    {!! Form::hidden('body', @$body) !!}
    {!! Form::hidden('meta_title', @$meta_title) !!}
    {!! Form::hidden('meta_des', @$meta_des) !!}
@else

    {!! Form::label(trans('admin.body'), '', ['class'=>'control-label']) !!}
    <span class="multi" name="body">{!! Form::textarea('body', @$body, ['class'=>'form-control redactor']) !!}</span>
    <br/>

    {!! Form::label(trans('admin.meta_title'), '', ['class'=>'control-label']) !!}
    {!! Form::text('meta_title', @$meta_title, ['class'=>'form-control multi']) !!}<br/>

    {!! Form::label(trans('admin.meta_desc'), '', ['class'=>'control-label']) !!}
    {!! Form::textarea('meta_des', @$meta_des, ['class'=>'form-control multi']) !!}<br/>

@endif

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<div class="clearfix"></div><br/>