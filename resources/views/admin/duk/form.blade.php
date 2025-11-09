@include('admin.langs')

{!! Form::label(trans('admin.title').'*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br/>

{!! Form::label(trans('admin.body').'*', '', ['class'=>'control-label']) !!}
<span class="multi" name="body">{!! Form::textarea('body', @$body, ['class'=>'form-control redactor']) !!}</span><br/>

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />