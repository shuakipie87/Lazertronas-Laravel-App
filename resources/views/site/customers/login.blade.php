



<div class="input-label">

    <label>El. paštas<small>*</small>:</label>

    {!! Form::email('email', @$email, ['class'=>'form-control']) !!}

    <div></div>

</div>



<div class="input-label">

    <label>Slaptažodis<small>*</small>:</label>

    {!! Form::password('password', ['class'=>'form-control']) !!}

    <div></div>

</div>



@if(!isset($loginPopup))
    @if(isset($customerPages['forgot']) && isset($customerPages))
        <a href="{{ $customerPages['forgot']->category_link }}" class="link">{{ $customerPages['forgot']->name }}</a>
    @endif
@endif

{!! Form::submit('Prisijungti', ['class'=>'btn btn-info btn-red']) !!}



@if(isset($loginPopup))
    @if(isset($customerPages['forgot']) && isset($customerPages))
        <a href="{{ $customerPages['forgot']->category_link }}" class="link">{{ $customerPages['forgot']->name }}</a>
    @endif
@endif



