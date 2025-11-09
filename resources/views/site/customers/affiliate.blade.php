@extends('site.layout')

@section('content')

    <div class="page-menu">
        <?php $currentPage = 'affiliate'; ?>
        @include('site.customers.menu')
    </div>
    <div class="page page-customer page-affiliate text-center">

        @if($loggedCustomer->activeAffiliate)
            @if (\Session::get('affiliateSuccessMessage'))
                <p class="alert alert-success">Sveikiname, Jūs buvote sėkmingai įtraukta(-s) į lojalumo programą.
                    Daugiau apie jos galimybes galite paskaityti <a href="{{ \App\Category::find(104)->link }}">čia</a>.</p>
            @endif
            <div class="row affiliate-row">
                <div class="col col-lg-4 col-md-12 col-12 mb-lg-0 mb-5">
                    @include('site.customers.affiliateInfo')
                </div>
                <div class="col col-lg-4 col-md-6 col-12 mb-md-0 mb-5">
                    @include('site.customers.affiliateMoney')
                </div>
                <div class="col col-lg-4 col-md-6 col-12">
                    @include('site.customers.affiliateReservations')
                </div>
            </div>

        @else
            @svg('no-loyalty.svg', 'Nedalyvauja')
            <p class="affiliate-info mt-4">
                {{ ($loggedCustomer->affiliates()->count() > 0)?'Jūsų lojalumo nuoroda nebeaktyvi.':trans('db.affiliateNewInfo') }}
            </p>
            <a href="{{ \App\Category::find(104)->link }}" class="btn btn-red ">Sužinoti daugiau</a><br/>
            <a href="{{ action('Frontend\CustomerController@createAffiliate') }}"
               class="btn btn-red mt-2" data-toggle="modal" data-target="#newAffiliateConfirm">{{ ($loggedCustomer->affiliates()->count() > 0)?'Generuoti iš naujo':'Dalyvauyti' }}</a>
        @endif
    </div>

@endsection


@section('footer')
    @include('site/customers/popupAffiliateConfirm')
@endsection