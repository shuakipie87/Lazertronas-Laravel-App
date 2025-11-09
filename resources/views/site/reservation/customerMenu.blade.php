<div id="customerMenu" style="display:none" @if($loggedCustomer) data-customer-logged @endif>
    <div class="box text-center" data-customerMenu="register" data-toggle="collapse" data-target="#reservationRegister">
        <p>
            @svg('register-icon.svg', 'Registruotis')
            Registruotis
        </p>
    </div>
    <div class="collapse customerMenu-collapse" id="reservationRegister">
        <div class="alert alert-danger" style="display:none" data-popup-register-error></div>
        {!! Form::open(array('action' => 'Frontend\CustomerController@registerStore')) !!}
        {!! Form::hidden('ajax', 1) !!}
        <?php $reservationRegister = TRUE; ?>
        @include('admin/customers/form')
        {!! Form::close() !!}
    </div>

    <div class="box text-center" data-customerMenu="login" data-toggle="collapse" data-target="#reservationLogin">
        <p>
            @svg('login-icon.svg', 'Prisijungti')
            Prisijungti
        </p>
    </div>
    <div class="collapse customerMenu-collapse" id="reservationLogin">
        {!! Form::open(array('action' => 'Frontend\CustomerController@loginStore')) !!}
        <div class="alert alert-danger" style="display:none" data-popup-login-error></div>
        {!! Form::hidden('ajax', 1) !!}
        @include('site.customers.login')
        {!! Form::close() !!}
    </div>

    <div class="box text-center" data-customerMenu-guest="guest">
        <p>
            @svg('mano-rezervacijos.svg', 'Rezervacija be registracijos')
            <span>Rezervacija be registracijos</span>
        </p>
    </div>

    <p class="info">Registruoti vartotojai gali dalyvauti lojalumo programoje ir žaisti
        nemokamai!</p>
</div>