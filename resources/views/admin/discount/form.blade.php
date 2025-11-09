@include('admin/langs')

{!! Form::checkbox('status', 1, @$status, ['class'=>'form-control radio']) !!} Neaktyvus<br/>

{!! Form::label('Nuolaidos Kodas*', '', ['class'=>'control-label']) !!}
{!! Form::text('code', @$code, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Nuolaidos dydis*', '', ['class'=>'control-label']) !!}
{!! Form::text('size', @$size, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Kuriomis savaitės dienomis galima panaudoti ', '',
    ['class'=>'control-label', 'data-comment' => ' Nieko nepažymėjus - visomis']) !!}<br/>
@for($i=1; $i<8; $i++)
    {!! Form::checkbox('weekdays_array[]', $i,
        (isset($item) && $item->weekdaysArray && in_array($i, $item->weekdaysArray))?true:false,
        ['class'=>'form-control radio'])
    !!} {{ App\Calendar::WEEKDAYS_NAMES[$i] }}<br/>
@endfor
<br/>

{!! Form::label('Panaudojimų kartai', '', ['class'=>'control-label']) !!}
{!! Form::text('count_max', @$count_max, ['class'=>'form-control']) !!}<br/>

{!! Form::label('Galioja nuo', '', ['class'=>'control-label']) !!}
{!! Form::text('active_from', @$active_from, ['class'=>'form-control datepicker']) !!}<br/>

{!! Form::label('Galioja iki', '', ['class'=>'control-label']) !!}
{!! Form::text('active_to', @$active_to, ['class'=>'form-control datepicker']) !!}<br/>

{!! Form::submit(trans('admin.submit'), ['class'=>'btn btn-info btn-lg']) !!}
<br /><br />
