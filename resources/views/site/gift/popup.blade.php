<div class="modal fade reservation-popup gift-popup" id="giftModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="popup row">
                <div class="col-md-4 col-sm-12">
                    <div class="box data row p-0 position-relative">
                        <p class="vertical-center" data-gift-popup-body>{{ trans('db.giftInfo') }}</p>
                    </div>
                    <div class="box data row d-none"></div>
                    <div class="box price row">
                        <div class="col-4 text-right">
                            <span class="fa-laz"><svg aria-hidden="true" data-prefix="fal" data-icon="euro-sign" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-inline--fa fa-euro-sign fa-w-10"><path fill="currentColor" d="M303.625 444.131c-1.543-6.481-8.063-10.445-14.538-8.874-10.014 2.43-25.689 5.304-43.827 5.304-80.726 0-141.733-46.614-160.837-120.561h155.241a12 12 0 0 0 11.784-9.731l1.541-8c1.425-7.402-4.246-14.269-11.784-14.269H77.646c-1.849-20.951-1.849-43.664.616-64h178.657a12 12 0 0 0 11.784-9.731l1.541-8c1.425-7.402-4.246-14.269-11.784-14.269H85.04c20.951-70.25 80.111-120.561 159.604-120.561 14.725 0 28.452 2.194 37.551 4.086 6.282 1.306 12.47-2.581 14.05-8.799l3.93-15.475c1.689-6.652-2.529-13.383-9.262-14.718C280.423 34.452 264.068 32 245.26 32 143.582 32 63.472 100.181 39.439 192H12c-6.627 0-12 5.373-12 12v8c0 6.627 5.373 12 12 12h21.893c-2.466 17.87-1.849 49.827-.617 64H12c-6.627 0-12 5.373-12 12v8c0 6.627 5.373 12 12 12h26.207c21.568 96.749 101.678 160 207.053 160 22.511 0 41.595-3.426 53.081-6.106 6.47-1.51 10.465-7.999 8.926-14.462l-3.642-15.301z" class=""></path></svg></span>
                        </div>
                        <div class="col-8 pl-0">
                            <h5>Kaina:</h5>
                            <span id="reservation-price-target" data-gift-popup-price>0 EUR</span>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="col-md-8 col-sm-12 pr-0 popup-col-info">

                        <div class="close" data-dismiss="modal" aria-label="Uždaryti">
                            <span class=""><svg aria-hidden="true" data-prefix="fal" data-icon="times" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-inline--fa fa-times fa-w-10"><path fill="currentColor" d="M193.94 256L296.5 153.44l21.15-21.15c3.12-3.12 3.12-8.19 0-11.31l-22.63-22.63c-3.12-3.12-8.19-3.12-11.31 0L160 222.06 36.29 98.34c-3.12-3.12-8.19-3.12-11.31 0L2.34 120.97c-3.12 3.12-3.12 8.19 0 11.31L126.06 256 2.34 379.71c-3.12 3.12-3.12 8.19 0 11.31l22.63 22.63c3.12 3.12 8.19 3.12 11.31 0L160 289.94 262.56 392.5l21.15 21.15c3.12 3.12 8.19 3.12 11.31 0l22.63-22.63c3.12-3.12 3.12-8.19 0-11.31L193.94 256z" class=""></path></svg></span>
                        </div>
                        <h4>Dovanų kuponas</h4>
                        @include('site/gift/form')
                </div>
            </div>

        </div>
    </div>

    <div class="d-none">
        <div data-gift-popup-info-price="0">0  EUR</div>
        <div data-gift-popup-info-body="0">{{ trans('db.giftInfo') }}</div>
        @foreach(App\GiftsInfo::all() as $one)
            <div data-gift-popup-info-price="{{ $one->id }}">{{ $one->price }}  EUR</div>
            <div data-gift-popup-info-body="{{ $one->id }}">{{ $one->body }}</div>
        @endforeach
    </div>
</div>


<div class="modal fade reservation-popup" id="giftTemplateSimple" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="popup">
                <div class="position-relative">
                    <div class="close" data-dismiss="modal" aria-label="Uždaryti">
                        <span class=""><svg aria-hidden="true" data-prefix="fal" data-icon="times" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-inline--fa fa-times fa-w-10"><path fill="currentColor" d="M193.94 256L296.5 153.44l21.15-21.15c3.12-3.12 3.12-8.19 0-11.31l-22.63-22.63c-3.12-3.12-8.19-3.12-11.31 0L160 222.06 36.29 98.34c-3.12-3.12-8.19-3.12-11.31 0L2.34 120.97c-3.12 3.12-3.12 8.19 0 11.31L126.06 256 2.34 379.71c-3.12 3.12-3.12 8.19 0 11.31l22.63 22.63c3.12 3.12 8.19 3.12 11.31 0L160 289.94 262.56 392.5l21.15 21.15c3.12 3.12 8.19 3.12 11.31 0l22.63-22.63c3.12-3.12 3.12-8.19 0-11.31L193.94 256z" class=""></path></svg></span>
                    </div>
                    <h4>Paprastas kupono dizainas</h4>
                    <img src="/images/pdfs/simple_1.jpg" alt="" style="max-width:100%" />
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade reservation-popup" id="giftTemplateParty" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="popup">
                <div class="position-relative">
                <div class="close" data-dismiss="modal" aria-label="Uždaryti">
                    <span class=""><svg aria-hidden="true" data-prefix="fal" data-icon="times" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-inline--fa fa-times fa-w-10"><path fill="currentColor" d="M193.94 256L296.5 153.44l21.15-21.15c3.12-3.12 3.12-8.19 0-11.31l-22.63-22.63c-3.12-3.12-8.19-3.12-11.31 0L160 222.06 36.29 98.34c-3.12-3.12-8.19-3.12-11.31 0L2.34 120.97c-3.12 3.12-3.12 8.19 0 11.31L126.06 256 2.34 379.71c-3.12 3.12-3.12 8.19 0 11.31l22.63 22.63c3.12 3.12 8.19 3.12 11.31 0L160 289.94 262.56 392.5l21.15 21.15c3.12 3.12 8.19 3.12 11.31 0l22.63-22.63c3.12-3.12 3.12-8.19 0-11.31L193.94 256z" class=""></path></svg></span>
                </div>
                <h4>Šventinis kupono dizainas</h4>
                <img src="/images/pdfs/party_1.jpg" alt="" style="max-width:100%" />
                </div>
            </div>
        </div>
    </div>
</div>