@if(!$item)
    <div class="alert-danger alert">Tokios rezervacijos nėra.</div>
@else
    <?php
    $invitation = $item->invitations()->first();
    $readonly = ($invitation && $invitation->isPast) ? 'readonly' : '';
    $disabled = ($invitation && $invitation->isPast) ? 'disabled' : '';
    ?>
    <div class="alert alert-success" style="display:none" data-recipients-success>
        Pakvietimas buvo sukurtas<span data-recipients-invitation-type-send> ir sėkmingai išsiųstas Jūsų draugams</span>!
    </div>
    <div class="alert alert-success" style="display:none" data-recipients-cancel-success>
        Pakvietimo siuntimas atšauktas.
    </div>
    {!! Form::open(array('action' => 'Frontend\CustomerController@reservationInvitation')) !!}
    {!! Form::hidden('reservaion_id', $item->CancelId) !!}

    <div class="alert alert-danger" style="display:none" data-recipients-error></div>

    <div class="input-label-simple">
        <label>Kvietimo tipas:</label>
        {!! Form::radio('sender', 0, (($invitation && $invitation->sender == 0) || !$invitation)?TRUE:FALSE, ['id' => 'sender-0', $disabled => $disabled, 'data-recipients-invitation-type']) !!}
        <label for="sender-0" class="label-radio">Nepersonalizuotas</label>
        <br class="d-sm-none d-block">
        {!! Form::radio('sender', 1, ($invitation && $invitation->sender == 1)?TRUE:FALSE, ['class' => 'ml-sm-3 ml-0', 'id' => 'sender-1', $disabled => $disabled, 'data-recipients-invitation-type']) !!}
        <label for="sender-1" class="label-radio">Personalizuotas</label>
        <div></div>
    </div>

    <div class="input-label mb-3">
        <label>Kvietėjo vardas<small>*</small>:</label>
        {!! Form::text('inviter', ($invitation)?$invitation->inviter:'', ['class'=>'form-control', $readonly => $readonly]) !!}
        <div></div>
    </div>
    <div class="input-label-simple">
        <label>Pakvietimo adresatai <span>(vardus rašykite kreipinio forma, pvz.: Jonai Jonaiti)</span>:</label>
        <div data-recipients>
            @if($invitation)
                @foreach($invitation->recipients as $one)
                    <div class="row">
                        <div class="col col-sm-6 col-12 pr-sm-0 pr-3" data-recipients-invitation-type-person>
                            <div class="input-label">
                                <label>Adresato vardas<small>*</small>:</label>
                                {!! Form::text('recipients_names[]',  $one->name, ['class'=>'form-control', $readonly => $readonly]) !!}
                            </div>
                        </div>
                        <div class="col">
                            <div class="input-label">
                                <label>Tel. nr. (+370)<small>*</small>:</label>
                                {!! Form::text('recipients_phones[]',  $one->phone, ['class'=>'form-control', $readonly => $readonly]) !!}
                            </div>
                        </div>
                        @if(empty($readonly))
                            <div class="col col-auto pl-0 recipient-close" data-recipients-remove-btn>
                                <svg aria-hidden="true" data-prefix="fal" data-icon="times" role="img"
                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                     class="svg-inline--fa fa-times fa-w-10">
                                    <path fill="currentColor"
                                          d="M193.94 256L296.5 153.44l21.15-21.15c3.12-3.12 3.12-8.19 0-11.31l-22.63-22.63c-3.12-3.12-8.19-3.12-11.31 0L160 222.06 36.29 98.34c-3.12-3.12-8.19-3.12-11.31 0L2.34 120.97c-3.12 3.12-3.12 8.19 0 11.31L126.06 256 2.34 379.71c-3.12 3.12-3.12 8.19 0 11.31l22.63 22.63c3.12 3.12 8.19 3.12 11.31 0L160 289.94 262.56 392.5l21.15 21.15c3.12 3.12 8.19 3.12 11.31 0l22.63-22.63c3.12-3.12 3.12-8.19 0-11.31L193.94 256z"
                                          class=""></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="row">
                    <div class="col col-sm-6 col-12 pr-sm-0 pr-3" data-recipients-invitation-type-person>
                        <div class="input-label">
                            <label>Adresato vardas<small>*</small>:</label>
                            {!! Form::text('recipients_names[]', '', ['class'=>'form-control', $readonly => $readonly]) !!}
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-label">
                            <label>Tel. nr. (+370)<small>*</small>:</label>
                            {!! Form::text('recipients_phones[]', '', ['class'=>'form-control', $readonly => $readonly]) !!}
                        </div>
                    </div>
                    @if(empty($readonly))
                        <div class="col col-auto pl-0 recipient-close" data-recipients-remove-btn>
                            <svg aria-hidden="true" data-prefix="fal" data-icon="times" role="img"
                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                 class="svg-inline--fa fa-times fa-w-10">
                                <path fill="currentColor"
                                      d="M193.94 256L296.5 153.44l21.15-21.15c3.12-3.12 3.12-8.19 0-11.31l-22.63-22.63c-3.12-3.12-8.19-3.12-11.31 0L160 222.06 36.29 98.34c-3.12-3.12-8.19-3.12-11.31 0L2.34 120.97c-3.12 3.12-3.12 8.19 0 11.31L126.06 256 2.34 379.71c-3.12 3.12-3.12 8.19 0 11.31l22.63 22.63c3.12 3.12 8.19 3.12 11.31 0L160 289.94 262.56 392.5l21.15 21.15c3.12 3.12 8.19 3.12 11.31 0l22.63-22.63c3.12-3.12 3.12-8.19 0-11.31L193.94 256z"
                                      class=""></path>
                            </svg>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
    @if(empty($readonly))
        <div class="input-label-simple recipients-add">
            <a href="#" class="btn btn-red" data-recipients-add-btn>@svg('user-plus.svg', 'Pridėti adresatą') Pridėti
                adresatą</a>
            <span>Norėdami pridėti dar vieną adresatą, spauskite mygtuką.</span>
        </div>
    @endif
    <div class="recipients-list-error text-left">
        <div></div>
    </div>
    <hr/>
    <div class="input-label-simple mt-1 mb-1">
        <label>Pakvietimo SMS šablonas:</label>
        <div data-recipients-template class="recipients-template">
            {!! \App\InvitationsRecipient::invitationTemplate($item) !!}
        </div>
    </div>
    <hr/>
    <div class="recipients-send row">
        <div class="col col-auto">
            <div class="input-label-simple">
                <label>Kvietimus išsiųsti:</label>
                {!! Form::radio('type', 0, ($invitation && $invitation->type == 0)?TRUE:FALSE, ['id' => 'type-0', 'data-recipients-type' => '']) !!}
                <label for="type-0" class="label-radio">Dabar (bus išsiųsta nedelsiant)</label>
            </div>
        </div>
        <div class="col text-sm-right text-left mt-auto pl-sm-3 pl-0">
            <div class="input-label-simple d-inline-block">
                {!! Form::radio('type', 1, ($invitation && $invitation->type == 1)?TRUE:FALSE, ['class' => 'ml-3', 'id' => 'type-1', 'data-recipients-type' => '']) !!}
                <label for="type-1" class="label-radio">Nurodytu laiku:</label>
            </div>
            <div data-recipients-date class="d-inline-block">
                <div class="input-label recipients-data">
                    <label>{{ date('Y/m/d') }}</label>
                    {!! Form::text('sending_date', ($invitation)?$invitation->SendingDateShort:'',
                       ['class'=>'form-control datepicker', 'autocomplete' => 'off', $readonly => $readonly]) !!}
                    @svg('calendar-solid.svg', 'Data')
                </div>
                <div class="input-label-simple recipients-time">
                    <?php function times($v)
                    {
                        return ($v < 10) ? '0' . $v . ':00' : $v . ':00';
                    } $times = array_map('times', range(0, 24))?>
                    {!! Form::select('sending_time', array_combine($times, $times) , ($invitation)?$invitation->sendingTimeShort:'', ['class'=>'form-control',
                   'autocomplete' => 'off', $readonly => $readonly]) !!}
                    @svg('clock.svg', 'Laikas')
                </div>
            </div>
        </div>
    </div>
    <div class="recipients-send-error text-left">
        <div></div>
    </div>
    <hr/>
    @if(empty($readonly))
        <div class="recipients-btn text-left">
            <p class="d-inline-block">
                <small>*</small>
                - privaloma informacija
            </p>
            {!! Form::button('SIŲSTI KVIETIMUS', ['class'=>'btn btn-red', 'data-recipients-btn']) !!}
            @if($invitation)
                <a href="#" class="btn btn-grey" data-recipients-cancel-btn>Atšaukti siuntimą</a>
            @endif
        </div>
    @else
        <div class="alert-info alert">Kvietimas jau išsiųstas</div>
    @endif
    {!! Form::close() !!}


@endif