@include('admin/langs')

@if(Auth::guard('admin')->user()->id==1)
    {!! Form::label('Sisteminis vardas*', '', ['class'=>'control-label']) !!}
    {!! Form::text('key', @$key, ['class'=>'form-control']) !!}<br/>
@else
    {!! Form::hidden('key', @$key, ['class'=>'form-control']) !!}
@endif

{!! Form::label(trans('admin.title').'*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br/>

{!! Form::label(trans('admin.body').'*', '', ['class'=>'control-label']) !!}
<span class="multi" name="body">{!! Form::textarea('body', @$body, ['class'=>'form-control redactor']) !!}</span><br/>

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />