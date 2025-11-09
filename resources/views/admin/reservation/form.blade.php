@include('admin/langs')

{!! Form::label('Statusas*', '', ['class'=>'control-label']) !!}
{!! Form::select('status', App\Reservation::STATUSES, @$status, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Kalendorius*', '', ['class'=>'control-label']) !!}
{!! Form::select('calendar_id', \App\Calendar::pluck('name', 'id')->toArray(), @$city, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Rezervacijos data*', '', ['class'=>'control-label']) !!}
{!! Form::text('data', @$data, ['class'=>'form-control datepicker', 'autocomplete' => 'off']) !!}<br/>

{!! Form::label('Laikas nuo*', '', ['class'=>'control-label']) !!}
{!! Form::text('time_from', (isset($item))?$item->TimeFromShort:'', ['class'=>'form-control timepicker', 'autocomplete' => 'off']) !!}<br/>

{!! Form::label('Laikas iki*', '', ['class'=>'control-label']) !!}
{!! Form::text('time_to', (isset($item))?$item->TimeToForm:'', ['class'=>'form-control timepicker', 'autocomplete' => 'off']) !!}<br/>

{!! Form::label('Kaina*', '', ['class'=>'control-label']) !!}
{!! Form::text('total', @$total, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Vardas, pavardė*', '', ['class'=>'control-label']) !!}
{!! Form::text('name', @$name, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Tel.*', '', ['class'=>'control-label']) !!}
{!! Form::text('phone', @$phone, ['class'=>'form-control', 'placeholder' => '+370']) !!}<br/>

{!! Form::label('El. paštas*', '', ['class'=>'control-label']) !!}
{!! Form::text('email', @$email, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Komentaras', '', ['class'=>'control-label']) !!}
{!! Form::textarea('comment', @$comment, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Žaidėjų skaičius', '', ['class'=>'control-label']) !!}
{!! Form::number('players', @$players, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Šventės tipas', '', ['class'=>'control-label']) !!}
{!! Form::select('celebration_type', \App\Reservation::CELEBRATION_TYPES, @$celebration_type, ['class'=>'form-control']) !!}<br/>

{!! Form::checkbox('filming', 1, @$filming, ['class'=>'form-control radio']) !!} Sutinku, kad žaidimas būtų filmuojamas.<br/><br/>
{!! Form::checkbox('newsletter', 1, @$newsletter, ['class'=>'form-control radio']) !!} Sutinku gauti Lazertrono specialius pasiūlymus ir naujienas el. paštu.<br/><br/>
{!! Form::checkbox('invoice', 1, @$invoice, ['class'=>'form-control radio']) !!} Reikalinga sąskaita<br/><br/>

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />