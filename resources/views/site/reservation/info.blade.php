<div class="reservation-info">
    @if($reservationOrder->status == \App\Reservation::STATUS_UNPAID)
        <div class="alert alert-danger">Jūsų rezervacija neapmokėta.</div>
    @elseif($reservationOrder->status == \App\Reservation::STATUS_CANCELED)
        <div class="alert alert-danger">Informuojame, kad Jūsų rezervacija buvo sėkmingai atšaukta.
            El. paštu išsiuntėme Jums detalią atšaukto vizito informaciją.</div>
    @else
    {!! Form::open(array('action' => ['Frontend\CalendarController@cancelReservation'], 'data-reservation-cancel' => '')) !!}
        {!! Form::hidden('cancel_id', $reservationOrder->cancelId, ['class'=>'form-control']) !!}
        <div class="line">
            Jūsų vardas, pavardė:
            <span>{{ $reservationOrder->name }}</span>
        </div>
        <div class="line">
            Tel.:
            <span>{{ $reservationOrder->phone }}</span>
        </div>
        <div class="line">
            El. paštas:
            <span>{{ $reservationOrder->email }}</span>
        </div>
        <div class="line textarea">
            Jūsų pastabos, komentarai
            <span>{{ $reservationOrder->comment }}</span>
        </div>
        <div class="line">
            Nuolaidų kupono kodas:
            <span>{{ (!empty($reservationOrder->discount))?$reservationOrder->discount:'nenaudojamas' }}</span>
        </div>
        Būsime dėkingi, jei nurodysite rezervacijos atšaukimo priežastį:
        <div class="input-label">
            <label>Jūsų tekstas:</label>
            {!! Form::textarea('cancel_comment', @$cancel_comment, ['class'=>'form-control']) !!}
        </div>
        {!! Form::submit('ATŠAUKTI REZERVACIJĄ', ['class'=>'btn']) !!}
    {!! Form::close() !!}
    @endif
</div>