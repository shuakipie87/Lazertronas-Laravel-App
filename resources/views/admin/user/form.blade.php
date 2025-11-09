{!! Form::label(trans('admin.name').'*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br/>

{!! Form::label(trans('admin.email').'*', '', ['class'=>'control-label']) !!}
{!! Form::text('email', @$email, ['class'=>'form-control']) !!}<br/>

{!! Form::label(trans('admin.password').'*', '', ['class'=>'control-label',
'data-comment'=>trans('admin.password_for_change')]) !!}
{!! Form::password('pass', ['class'=>'form-control']) !!}<br/>

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />
