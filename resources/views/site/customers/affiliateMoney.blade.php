@svg('lojalumo suma.svg', 'Mano sukaupta lojalumo suma')
<p class="margin-1">Mano sukaupta lojalumo suma</p>

<p class="color-red money-text">{{ $loggedCustomer->activeAffiliate->moneyCurrent }} EUR</p>
<div class="margin-4">
    Galioja nuo {{ $loggedCustomer->activeAffiliate->created_at->format('Y-m-d') }} iki
    {{ $loggedCustomer->activeAffiliate->invalid_at->format('Y-m-d') }}
</div>


@if($loggedCustomer->activeAffiliate->moneyCurrent > 0)
    <p class="mt-4 mb-2">Nuolaidos kodas: {{ $loggedCustomer->activeAffiliate->balance_code }}</p>
    <div><b>Dėmesio:</b> Nuolaidos kodas galioja visai lojalumo sumai, kurią turite
        panaudoti iš karto. Dalimis suma neskaidoma
    </div>
    <a href="/?useDiscount" class="btn btn-red mt-3">naudoti sukauptą nuolaidą</a>
@endif

<div class="font-weight-bold margin-3">Balanso panaudojimas:</div>
@foreach($loggedCustomer->money()->orderBy('id', 'DESC')->get() as $one)
    <div class="mb-2">
        {{ $one->created_at->format('Y-m-d') }}
        @if($one->type == \App\CustomersMoney::MONEY_TYPE_EXPIRED)

            Sukaupta balanso suma {{ $one->total }} EUR buvo nurašyta dėl pasibaigusio galiojimo laiko.<br/>
        @elseif($one->reservation)
            Balanso suma   {{ $one->total }} EUR buvo panauda  {{ $one->reservation->data }} rezervacijai.<br/>
        @endif
    </div>
@endforeach
