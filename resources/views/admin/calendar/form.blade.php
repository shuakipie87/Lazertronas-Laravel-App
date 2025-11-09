@include('admin/langs')

{!! Form::label('Miestas*', '', ['class'=>'control-label']) !!}
{!! Form::select('city', \App\Calendar::CITIES, @$city, ['class'=>'form-control']) !!}<br/>

{!! Form::label(trans('admin.title').'*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Nuoroda*', '', ['class'=>'control-label', 'data-comment'=>' (Nieko neįvedus - automatiškai pagal pavadinimą; unikalus)']) !!}
{!! Form::text('slug', @$slug, ['class'=>'form-control multi']) !!}<br/>

{!! Form::label('Adresas', '', ['class'=>'control-label']) !!}
{!! Form::text('address', @$address, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Telefonas', '', ['class'=>'control-label']) !!}
{!! Form::tel('phone', @$phone, ['class'=>'form-control']) !!}<br/>

{!! Form::label('El. paštas', '', ['class'=>'control-label']) !!}
{!! Form::email('email', @$email, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Papildomas mokestis', '', ['class'=>'control-label', 'data-comment'=>' (Taikomas tada kai dalyvauja daugiau nei 15 žmonių)']) !!}
{!! Form::number('players_fee', @$players_fee, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Papildomas pranešimas', '', ['class'=>'control-label', 'data-comment'=>'']) !!}
{!! Form::text('extra_text', @$extra_text, ['class'=>'form-control']) !!}<br/>

{!! Form::checkbox('time_for_cleanup', 1, @$time_for_cleanup, ['id'=>'time_for_cleanup']) !!}
{!! Form::label('time_for_cleanup', 'Reikalingas pusvalandis sutvarkymui', ['class'=>'control-label']) !!}<br/>

{!! Form::label('SMS tekstas', '', ['class'=>'control-label', 'data-comment' => 'Kintamieji: [data] - rezervacijos data, [time] - žaidimo laikas, [relax_time] poilsio zonos laikas']) !!}
{!! Form::textarea('sms_text', @$sms_text, ['class'=>'form-control', 'rows' => 5]) !!}<br/>

{!! Form::label(trans('admin.body').'', '', ['class'=>'control-label']) !!}
<span class="multi" name="body">{!! Form::textarea('body', @$body, ['class'=>'form-control redactor']) !!}</span><br/>

@include('admin/calendar/prices')

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />
