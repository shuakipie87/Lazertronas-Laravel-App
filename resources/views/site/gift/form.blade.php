<div data-gift-popup-form>

    @if(isset($giftOrder) && $giftOrder && $giftOrder->status == 1)
        <div class="alert alert-success" data-gift-popup-success>{{ trans('db.giftSuccess') }}</div>
    @else
        <div class="alert alert-success" style="display:none" data-gift-popup-success> Palaukite...</div>
    @endif
    @if(isset($giftOrder) && $giftOrder && $giftOrder->status != 1)
        <div class="alert alert-danger" data-gift-popup-error>Jūsų dovanų kuponas neapmokėtas.</div>
    @else
        <div class="alert alert-danger" style="display:none" data-gift-popup-error></div>
    @endif

    {!! Form::open(array('action' => ['Frontend\GiftController@store'], 'files' => true, 'style' => (isset($giftOrder) && $giftOrder)?'display:none':'')) !!}


    <div class="input-label select-label">
        <label>Pasirinkite dovanų kupono sumą<small>*</small><span>:</span></label>
        {!! Form::select('total', App\GiftsInfo::getSelect(), @$size, ['class'=>'form-control', 'data-gift-popup-form-price' => '']) !!}
        <div></div>
    </div>
    <div class="input-label select-label">
        <label>Kupono dizainas<small>*</small><span>:</span></label>
        {!! Form::text('template2', 'Kupono dizainas', ['class'=>'form-control', 'readonly' => 'readonly']) !!}
        {!! Form::select('template', App\GiftsInfo::TEMPLATES, @$template, ['class'=>'form-control d-none', 'data-gift-popup-template-select' => '']) !!}
        <div></div>
    </div>
    <div class="input-label images-list">
        <div data-gift-popup-template="1">
            <span>
                <img src="/images/pdfs/simple_1.jpg" alt=""/>
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="search" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-search fa-w-16"><path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z" class=""></path></svg>
            </span>
            Paprastas
        </div>
        <div data-gift-popup-template="2">
            <span>
                <img src="/images/pdfs/party_1.jpg" alt=""/>
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="search" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-search fa-w-16"><path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z" class=""></path></svg>
            </span>
            Šventinis
        </div>
    </div>
    <div class="input-label">
        <label>Jūsų vardas, pavardė
            <small>*</small>
            :</label>
        {!! Form::text('name', @$name, ['class'=>'form-control']) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>Tel.
            <small>*</small>
            :+370</label>
        {!! Form::tel('phone', @$phone, ['class'=>'form-control']) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>El. paštas
            <small>*</small>
            :</label>
        {!! Form::email('email', @$email, ['class'=>'form-control']) !!}
        <div></div>
    </div>
    <div class="input-label">
        <label>Papildomos pastabos:</label>
        {!! Form::textarea('comment', @$comment, ['class'=>'form-control']) !!}
    </div>
    <p>
        <small>*</small>
        - privaloma informacija
    </p>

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

        <div class="row mb-lg-5 mb-0 mt-lg-0 mt-3 text-center payments">
            @foreach(\App\Payment::whereNull('hide')->get() as $one)
                <div class="col col-sm-3 mb-2">
                    {!! Form::radio('payment_id', $one->id, FALSE, ['id' => 'payment_id_g_'.$one->id, 'class', 'hidden']) !!}
                    <label for="payment_id_g_{{ $one->id }}">{!! $one->img !!}</label>
                </div>
            @endforeach
        </div>
    <div class="btn-box">
        {!! Form::submit('Mokėti', ['class'=>'btn', 'data-gift-popup-btn' => '']) !!}
    </div>

    {!! Form::close() !!}
</div>