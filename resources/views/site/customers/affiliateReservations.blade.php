@svg('rezervacijos-atliktos.svg', 'Rezervacijos atliktos')
<p class="margin-1 margin-5 mb-0">Rezervacijos, atliktos per mano nuorodas</p>
<div class="margin-1 margin-5 mt-0">Draugų pasinaudotos {{ \App\CustomersAffiliate::AFFILIATE_MONEY }} Eur nuolaidos.</div>

@if($loggedCustomer->activeAffiliate->reservationsNotSelf()->count() > 0)

    @foreach($loggedCustomer->activeAffiliate->reservationsNotSelf as $one)
        <div class="mb-2">
            {{ $one->created_at->format('Y-m-d') }}
            {{ \App\Reservation::STATUSES[$one->status] }}
        </div>
    @endforeach

    <a href="{{ \App\Category::find(104)->link }}" class="btn btn-red ">Kaip tai veikia?</a>
@else
    <div>Rezervacijų nėra.</div>
@endif
