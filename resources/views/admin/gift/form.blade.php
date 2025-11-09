@include('admin/langs')



{!! Form::label('Pavadinimas*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Suma*', '', ['class'=>'control-label']) !!}
{!! Form::text('price', @$price, ['class'=>'form-control']) !!}<br/>

{!! Form::checkbox('is_super', 1, @$is_super, ['class'=>'form-control radio']) !!} Kuponas galioja bet kokios sumos/dienos rezervacijai be išimčių<br/><br/>

{!! Form::label(trans('admin.body').'', '', ['class'=>'control-label']) !!}
<span class="multi" name="body">{!! Form::textarea('body', @$body, ['class'=>'form-control redactor2']) !!}</span><br/>

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />
