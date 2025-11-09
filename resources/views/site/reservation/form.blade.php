<div data-reservation-popup>
    <div class="alert alert-danger" style="display:none" data-reservation-popup-error></div>
    <div class="alert alert-success" style="display:none" data-reservation-popup-success>Palaukite...</div>
    {!! Form::open(array('action' => ['Frontend\CalendarController@storeReservation'], 'files' => true,
        'data-reservation-form' => '')) !!}

    {!! Form::hidden('data', @$data) !!}
    {!! Form::hidden('time_from', @$time_from) !!}
    {!! Form::hidden('time_to', @$time_to) !!}
    {!! Form::hidden('calendar_id', @$calendar_id) !!}

    <div class="input-label">
        <label>
            {!! ($loggedCustomer)?$loggedCustomer->fullName:'Jūsų vardas, pavardė<small>*</small>:' !!}
        </label>
        {!! Form::text('name', '', ['class'=>'form-control',
            'data-customerInfo' => ($loggedCustomer)?$loggedCustomer->fullName:'' ]) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>
            {!! ($loggedCustomer)?$loggedCustomer->phone:' Tel.<small>*</small>:+370' !!}
        </label>
        {!! Form::tel('phone', '', ['class'=>'form-control',
            'data-customerInfo' => ($loggedCustomer)?$loggedCustomer->phone:'']) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>
            {!! ($loggedCustomer)?$loggedCustomer->email:'El. paštas<small>*</small>:' !!}
        </label>
        {!! Form::email('email', '', ['class'=>'form-control',
            'data-customerInfo' => ($loggedCustomer)?$loggedCustomer->email:'' ]) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>Žaidėjų skaičius
            <small>*</small>
            :</label>
        {!! Form::number('players', '', ['class'=>'form-control']) !!}
        <div></div>
    </div>
    <span class="players-notice"></span>
    <div class="input-label select-label">
        <label>Šventės tipas<span>:</span></label>
        {!! Form::select('celebration_type', \App\Reservation::CELEBRATION_TYPES, '', ['class'=>'form-control']) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>Nurodykite šventės tipą ir apytikslį žaidėjų skaičių. Čia taip pat galite parašyti kitus
            komentarus:</label>
        {!! Form::textarea('comment', '', ['class'=>'form-control']) !!}
    </div>
    <div class="input-label">
        <?php $afc = ($loggedCustomer && $loggedCustomer->activeAffiliate && $loggedCustomer->activeAffiliate->moneyCurrent > 0 && \Request::has('useDiscount'))?$loggedCustomer->activeAffiliate->balance_code:'' ?>
        <label>{!! (!empty($afc))?$afc:' Nuolaidų kupono kodas:' !!}</label>
        {!! Form::text('discount', '', ['class'=>'form-control', 'data-customerInfo' => $afc]) !!}
        <div></div>
        <span class="btn btn-discount" data-reservation-popup-discount>Taikyti</span>
    </div>
    <p>
        <small>*</small>
        - privaloma informacija
    </p>

    <div class="">
        {!! Form::checkbox('filming', 1, @$filming, ['class' => 'd-none', 'data-checkbox-key' => 3]) !!}
        <span class="checkbox" data-checkbox="3"><span>&#10004;</span></span>
        <span class="checkbox-label" data-checkbox-label="3">
            Noriu ir sutinku, kad žaidimas būtų filmuojamas (žaidimo dalyvių leidimus turiu).
        </span>
        <a href="#filmingInfo" data-toggle="collapse" data-target="#filmingInfo">Papildoma informacija</a>
        <div class="collapse" id="filmingInfo">{!! trans('db.filmingInfo') !!}</div>
    </div>

    <div class="">
        {!! Form::checkbox('newsletter', 1, @$newsletter, ['class' => 'd-none', 'data-checkbox-key' => 4]) !!}
        <span class="checkbox" data-checkbox="4"><span>&#10004;</span></span>
        <span class="checkbox-label" data-checkbox-label="4">
            Sutinku gauti Lazertrono specialius pasiūlymus ir naujienas el. paštu.
        </span>
    </div>

    <div class="rules-error-box">
        <div class="rules-error">
            {!! Form::checkbox('rules', 1, @$rules, ['class' => 'd-none', 'data-checkbox-key' => 1]) !!}
            <span class="checkbox" data-checkbox="1"><span>&#10004;</span></span>
            <span class="checkbox-label" data-checkbox-label="1">Sutinku su Lazertrono</span>
            <a href="#" data-toggle="modal" data-target="#rulesModal">sąlygomis ir taisyklėmis</a>
            <div></div>
        </div>

        <div class="rules-error invoice-checkbox">
            {!! Form::checkbox('invoice', 1, @$invoice, ['class' => 'd-none', 'data-checkbox-key' => 2]) !!}
            <span class="checkbox" data-checkbox="2"><span>&#10004;</span></span>
            <span class="checkbox-label" data-checkbox-label="2">Bus reikalinga sąskaita faktūra <br/></span>
        </div>
    </div>
    <div class="invoice-notice" style="display: none"><p>Įrašykite įmonės rekvizitus komentarų skiltyje</p></div>

    <div class="row mb-lg-3 mb-0 mt-lg-0 mt-3 text-center payments">
        @foreach(\App\Payment::whereNull('hide')->get() as $one)
            <div class="col col-sm-3 mb-2">
                {!! Form::radio('payment_id', $one->id, FALSE, ['id' => 'payment_id_'.$one->id, 'class', 'hidden']) !!}
                <label for="payment_id_{{ $one->id }}">{!! $one->img !!}</label>
            </div>
        @endforeach
    </div>
    <div class="btn-box">
        <span>Neatlikus mokėjimo per 15 min., Jūsų rezervacija bus atšaukta</span>
        {!! Form::submit('Mokėti', ['class'=>'btn', 'data-reservation-popup-btn' => '']) !!}
    </div>

    {!! Form::close() !!}
</div>