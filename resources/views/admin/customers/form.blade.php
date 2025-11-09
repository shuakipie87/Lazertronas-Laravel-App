<div class="input-label">
    <label>Vardas<small>*</small></label>
    {!! Form::text('name', @$name, ['class'=>'form-control']) !!}
    <div></div>
</div>

<div class="input-label">
    <label>Pavardė<small>*</small></label>
    {!! Form::text('surname', @$surname, ['class'=>'form-control']) !!}
    <div></div>
</div>

<div class="input-label input-label-part input-label-part2 @if(isset($frontProfile)) d-none @endif">
    <label>El. paštas<small>*</small></label>
    {!! Form::email('email', @$email, ['class'=>'form-control',
        (isset($updatePassword) || isset($frontProfile))?'readonly':'' => (isset($updatePassword))?'readonly':'']) !!}
    <div></div>
</div>

<div class="input-label input-label-part">
    <label>Tel.<small>*</small>: {{ (!isset($frontProfile) && !isset($pageRegister))?'+370':'' }}</label>
    {!! Form::text('phone', @$phone, ['class'=>'form-control', (isset($frontProfile) || isset($pageRegister))?'placeholder':'data-phone' => '+370']) !!}
    <div></div>
</div>

@if(isset($updatePassword) && !isset($frontProfile))
    <h3>Naujas slaptažodis</h3>
@endif
@if(isset($frontProfile))
    </div><div class="col col-md-6">
        <h2>Prisijungimo duomenys</h2>
        <div class="input-label">
            <label class="label-password">El. paštas</label>
            <div class="form-control text-left input-transparent">{{ $item->email }}</div>
        </div>
    @endif

<div class="input-label">
    <label class="label-password">Slaptažodis<small>*</small></label>
    {!! Form::password('password', ['class'=>'form-control']) !!}
    <div></div>
</div>

<div class="input-label">
    <label class="label-password">Pakartoti slaptažodį<small>*</small></label>
    {!! Form::password('password2', ['class'=>'form-control']) !!}
    <div></div>
</div>

        @if(isset($frontProfile))
    </div></div>
        @endif
@if(isset($reservationRegister))
    <div>
        {!! Form::checkbox('newsletter', 1, @$newsletter, ['class' => 'd-none', 'data-checkbox-key' => 4]) !!}
        <span class="checkbox" data-checkbox="4"><span>&#10004;</span></span>
        <span class="checkbox-label" data-checkbox-label="4">
            Sutinku gauti Lazertrono specialius pasiūlymus ir naujienas el. paštu.
        </span>
    </div>
@endif
<div class="text-left link">
    <p   @if(isset($frontProfile)) class="d-none" @endif>
        <small>*</small>
        - privaloma informacija
    </p>

    @if(isset($registerPopup) || isset($pageRegister))
    <div>
        <div class="rules-error">
            {!! Form::checkbox('rules', 1, @$rules, ['class' => 'd-none', 'data-checkbox-key' => 1]) !!}
            <span class="checkbox" data-checkbox="1"><span>&#10004;</span></span>
            <span class="checkbox-label" data-checkbox-label="1">Sutinku su Lazertrono</span>
            <a href="#" data-toggle="modal" data-target="#rulesModal">sąlygomis ir taisyklėmis</a>
            <div></div>
        </div>
    </div>
    @endif
    @if(isset($registerPopup) || isset($pageRegister))
        <div>
            {!! Form::checkbox('newsletter', 1, @$newsletter, ['class' => 'd-none', 'data-checkbox-key' => 4]) !!}
            <span class="checkbox" data-checkbox="4"><span>&#10004;</span></span>
            <span class="checkbox-label" data-checkbox-label="4">
            Sutinku gauti Lazertrono specialius pasiūlymus ir naujienas el. paštu.
        </span>
        </div>
        @endif
</div>
@if(isset($frontProfile)) <hr /> @endif
{!! Form::submit((isset($frontProfile))?'Išsaugoti pakeitimus':'Registruotis', ['class'=>'btn btn-info btn-lg btn-red']) !!}
