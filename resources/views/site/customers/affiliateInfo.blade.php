@svg('lojalumo-nuoroda.svg', ' Mano lojalumo nuoroda')

<p class="margin-1 mb-0">Mano lojalumo nuoroda</p>
<div class="margin-1 mt-0">Pasidalink su draugais {{ \App\CustomersAffiliate::AFFILIATE_MONEY }} Eur nuolaida žaidimui Lazertrone.</div>
<p class="color-red">
    <a href="{{ $loggedCustomer->activeAffiliate->link }}"
       target="_blank" data-copy-link-box id="copyText"  tabindex="-1">{{ $loggedCustomer->activeAffiliate->link }}</a>
</p>
<a href="#" class="btn btn-red btn-copy" data-copy-link>Kopijuoti</a>
<div>
    Galioja nuo {{ $loggedCustomer->activeAffiliate->created_at->format('Y-m-d') }} iki
    {{ $loggedCustomer->activeAffiliate->invalid_at->format('Y-m-d') }}
</div>

{!! Form::open(array('action' => 'Frontend\CustomerController@shareAffiliate')) !!}
<p class="margin-2">Dalintis nuoroda</p>
<ul>
    <li>
        <p data-toggle="collapse" href="#collapseFacebook" role="button" aria-expanded="false"
           aria-controls="collapseFacebook">
            @svg('facebook-f.svg', 'Facebook') Facebook <span>@svg('angle-down.svg', 'Open')</span>
        </p>
        <div class="collapse text-xl-left text-center" id="collapseFacebook">
            <a href="https://www.facebook.com/dialog/share?app_id={{ env('FB_APP') }}&href={{ $loggedCustomer->activeAffiliate->link }}&quote=Labas! Kviečiu rezervuoti žaidimą Lazertrone su papildoma 5 Eur nuolaida. Nuolaidos kodas: {{ $loggedCustomer->activeAffiliate->slug }}"
               class="btn btn-red btn-copy" target="_blank">@svg('facebook-f.svg', 'Share on timeline') Share on
                timeline</a>
            <a href="fb-messenger://share/?app_id={{ env('FB_APP') }}&link={{ $loggedCustomer->activeAffiliate->link }}"
               class="btn btn-red btn-copy d-lg-none d-inline-block">@svg('facebook-messenger.svg', 'Share on Messenger') Share on
                Messenger</a>
        </div>
    </li>
    <li>
        <p data-toggle="collapse" href="#collapseSms" role="button" aria-expanded="false" aria-controls="collapseSms">
            @svg('sms.svg', 'Sms pranešimu') Sms pranešimu <span>@svg('angle-down.svg', 'Open')</span>
        </p>
        <div class="collapse" id="collapseSms">
            Gavėjų tel. numeriai, atskirti kabliataškiu:
            {!! Form::textarea('phones', '', ['class'=>'form-control', 'rows' => 3]) !!}

        </div>
    </li>
    <li>
        <p data-toggle="collapse" href="#collapseEmail" role="button" aria-expanded="false"
           aria-controls="collapseEmail">
            @svg('envelope.svg', 'El. paštu') El. paštu <span>@svg('angle-down.svg', 'Open')</span>
        </p>
        <div class="collapse" id="collapseEmail">
            Gavėjų el. pašto adresai, atskirti kabliataškiu:
            {!! Form::textarea('emails', '', ['class'=>'form-control', 'rows' => 3]) !!}
        </div>
    </li>
</ul>
<div class="alert alert-success mt-1" @if(!\Request::has('shareSuccess'))) style="display:none" @endif data-share-success>Sėkmingai pasidalinta.</div>
<div class="alert alert-danger mt-1" style="display:none" data-share-errors></div>
{!! Form::button('Siųsti', ['class'=>'btn btn-red', 'data-affiliate-share-btn']) !!}
{!! Form::close() !!}

<div class="font-weight-bold margin-3">Anksčiau siųsti pakvietimai:</div>
@foreach($loggedCustomer->shares()->orderBy('id', 'DESC')->get() as $one)
    <div class="mb-2">{{ $one->created_at->format('Y-m-d') }} {{ $one->value }}</div>
@endforeach
@if($loggedCustomer->shares()->count() == 0)
Jūs dar nesidalinote savo lojalumo nuorodą pasinaudoami sistemos galimybėmis ja dalintis per Facebook, SMS pranešimu ar el. paštu. Kviečiame išbandyti šią funkciją!
    @endif