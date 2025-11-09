@include('admin/langs')

{!! Form::hidden('calendar_id', $calendar->id, ['class'=>'form-control']) !!}

{!! Form::label('Data*', '', ['class'=>'control-label']) !!}
{!! Form::hidden('data_old', (isset($item))?$item->DataByItemTime:'') !!}
{!! Form::text('data', old('data', (isset($item))?$item->DataByItemTime:''),
    ['class'=>'form-control datepicker-multi', 'autocomplete' => 'off']) !!}<br/>

{!! Form::label('Komentaras', '', ['class'=>'control-label']) !!}
{!! Form::text('comment', @$comment, ['class'=>'form-control']) !!}<br/>

<?php $onlyDay = true; ?>
@include('admin/calendar/prices')

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />