@extends('site.layout')

@section('content')

    <div class="page-menu">
        <?php $currentPage = 'reservations'; ?>
        @include('site.customers.menu')
    </div>

    <div class="page page-customer">

        @if(Session::has('errors'))
            @include('errors.list')
        @endif
        @if(Session::has('error'))
            <p class="alert alert-danger">{{ Session::get('error') }}</p>
        @endif
        @if(Session::has('message'))
            <p class="alert alert-success">{{ Session::get('message') }}</p>
        @endif

        @if($loggedCustomer->reservations()->count() == 0)
            <div class="alert alert-danger">Apgailestaujame, tačiau šiuo metu Jūs neturite rezervacijų. Kviečiame
                <a href="/">rezervuoti žaidimo laiką</a>!
            </div>
        @else

            <table class="table table-hover customer-reservations">
                <tr>
                    <th>Data</th>
                    <th>Laikas</th>
                    <th>Žaidimo adresas</th>
                    <th>Suma</th>
                    <th>Komentaras</th>
                    <th>Žaidėjų sk.</th>
                    <th>Šventės tipas</th>
                    <th>Filmavimas</th>
                    <th>Naujienos</th>
                    <th></th>
                </tr>
                @foreach($loggedCustomer->reservations()->orderBy('data', 'DESC')->orderBy('time_from', 'DESC')->get() as $item)
                    <tr>
                        <td><span class="d-lg-none d-inline-block">Data: </span> {{ $item->data }}</td>
                        <td><span class="d-lg-none d-inline-block">Laikas: </span> {{ $item->InfoTimeString }}</td>
                        <td>
                            <span class="d-lg-none d-inline-block">Žaidimo adresas: </span> {{ $item->calendar->address }}
                        </td>
                        <td><span class="d-lg-none d-inline-block">Suma: </span> {{ $item->total }} EUR</td>
                        <td style="max-width: 150px;">
                            @if(!empty($item->comment))<span
                                    class="d-lg-none d-inline-block">Komentaras: </span>@endif{{ $item->comment }}
                        </td>
                        <td><span class="d-lg-none d-inline-block">Žaidėjų sk.: </span> {{ $item->players }}</td>
                        <td>
                            <span class="d-lg-none d-inline-block">Šventės tipas: </span>{{ ($item->celebration_type>0)?\App\Reservation::CELEBRATION_TYPES[$item->celebration_type]:'' }}
                        </td>
                        <td>
                            <span class="d-lg-none d-inline-block">Filmavimas: </span>{{ ($item->filming==1)?'Taip':'Ne' }}
                        </td>
                        <td>
                            <span class="d-lg-none d-inline-block">Naujienos: </span>{{ ($item->filming==1)?'Taip':'Ne' }}
                        </td>
                        <td class="text-right pr-0">
                            @if(\App\Reservation::STATUS_CANCELED == $item->status and !empty($item->cancel_comment))
                                {{ \App\Reservation::STATUSES[$item->status] }}
                                @if(!empty($item->cancel_comment))
                                    <br/><small>Komentaras: {{ $item->cancel_comment }}</small>
                                @endif
                            @elseif(\App\Reservation::STATUS_UNPAID == $item->status)
                                {{ \App\Reservation::STATUSES[$item->status] }}
                            @elseif(!$item->IsPast)
                                <a class="btn btn-red" href="#" data-toggle="modal"
                                   data-target="#customerReservationCancel"
                                   data-customer-reservation-cancel="{{ $item->CancelId }}">Atšaukti</a>
                                @if($item->invitations()->first())
                                    <a class="btn {{ ($item->invitations()->first()->isPast)?'btn-grey':'btn-info' }}"
                                       href="#" data-toggle="modal" data-target="#customerReservationInvitations"
                                       data-customer-reservation-invitations="{{ $item->CancelId }}">{{ ($item->invitations()->first()->isPast)?'Išsiųsta':'Laukiama siuntimo' }}</a>
                                @else
                                    <a class="btn btn-green" href="#" data-toggle="modal"
                                       data-target="#customerReservationInvitations"
                                       data-customer-reservation-invitations="{{ $item->CancelId }}">Siųsti kvietimą</a>
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>

            <p>
                <b>Dėmesio:</b> Nepamirškite išsiųsti pakvietimus būsimo žaidimo dalyviams. Kaip tai padaryti, galite
                <a href="{{ \App\Category::find(104)->link }}" class="color-red">rasti informacijos čia</a>.
            </p>
            <p>
                Atšaukti rezervaciją galite likus ne mažiau nei 2 d. iki renginio!
            </p>
        @endif

    </div>


@endsection

@section('footer')
    <script>
        $('#customerReservationInvitations').on('hidden.bs.modal', function (e) {
            location.reload();
        });
    </script>
@endsection
