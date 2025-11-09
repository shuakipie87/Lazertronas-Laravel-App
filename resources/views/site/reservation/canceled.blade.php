@extends('site.layout')

@section('content')
    <article class="reservation-inline">

        <?php $moduleName = 'reservationInline'; $popupName = null; ?>

            @include('site/reservation/popupView')

    </article>
@endsection

@section('footer_html')
    <div class="modal fade reservation-cancel" id="rulesReservationCancel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-content">

                    <div class="popup">
                        <div class="col-12">

                            <h4>Ar tikrai norite atšaukti rezervaciją?</h4>
                            <div class="clearfix"></div>

                            <div class="yes" data-reservation-cancel-btn>TAIP</div>
                            <div class="no" data-dismiss="modal">NE</div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection 