<div class="calendar row">

    <div class="col-xl-3 col-lg-4 col-md-5 pl-0  mb-1 mb-md-0">
        {!! Form::select('selected_month', $calendarMonths, $selectedData['Ym'], ['class'=>'selected-month']) !!}
        <article class="d-none d-md-block">
            <h2>{{ $pageItem->name }}</h2>
            <div class="room-info">
                <p>{{ $pageItem->address }}</p>
                <p>Tel. <a href="tel:{{ $pageItem->phone }}">{{ $pageItem->phone }}</a></p>
                <p>El.p.: <a href="mailto:{{ $pageItem->address }}">{{ $pageItem->email }}</a></p>
            </div>
            {!! $pageItem->body !!}
        </article>
    </div>

    <div class="col-xl-9 col-lg-8 col-md-7 pr-0">

        <div class="days">
            <div class="days-carousel-prev">
                <span class="fa-laz">
                    <svg aria-hidden="true" data-prefix="fal" data-icon="angle-left" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 512" class="svg-inline--fa fa-angle-left fa-w-6"><path fill="currentColor" d="M25.1 247.5l117.8-116c4.7-4.7 12.3-4.7 17 0l7.1 7.1c4.7 4.7 4.7 12.3 0 17L64.7 256l102.2 100.4c4.7 4.7 4.7 12.3 0 17l-7.1 7.1c-4.7 4.7-12.3 4.7-17 0L25 264.5c-4.6-4.7-4.6-12.3.1-17z" class=""></path>
                  </svg>
                </span>
            </div>
            <div class="days-carousel-next">
                <span class="fa-laz">
                    <svg aria-hidden="true" data-prefix="fal" data-icon="angle-right" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 512" class="svg-inline--fa fa-angle-right fa-w-6"><path fill="currentColor" d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z" class=""></path></svg>
                </span>
            </div>
            <div class="days-carousel">
                <?php $weekDay = $calendarDays['weekday']; $no = 1; ?>
                @for($i=$calendarDays['first']; $i<=$calendarDays['last']; $i++)
                    <div class="day {{ ($i==$selectedData['d'])?'selected-day':'' }}"
                         data-day="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}"
                         data-no="{{ $no }}"
                    >
                        <div>
                            <span>{{ ($i<10)?'0'.$i*1:$i }}</span>
                            {{ $calendarWeekdays[$weekDay] }}
                        </div>
                    </div>
                    <?php $weekDay++; if($weekDay>7) { $weekDay = 1; } $no++; ?>
                @endfor
                @if(!empty($calendarNextMonthName))
                    <div class="day-next-month">
                        <div>
                            <svg aria-hidden="true" data-prefix="fas" data-icon="arrow-right" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="svg-inline--fa fa-arrow-right fa-w-14"><path fill="currentColor" d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z" class=""></path></svg>
                            <br />{{ $calendarNextMonthName }}
                        </div>
                    </div>
                @endif
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="day-info">
            <h3 class="float-left col-xl-auto col-lg-12 pl-0" data-calendar-data-string>{{ $selectedData['mName'] }} {{ $selectedData['d'] }}d.</h3>
            <ul class="float-xl-right float-lg-left">
                <li>
                    <p><span></span> Laisvas laikas</p>
                    <p><span></span> Užimtas laikas</p>
                </li>
                <li>
                    <p><span></span> Jūsų žaidimo laikas</p>
                    <p><span></span> Jūsų laikas poilsio zonoje</p>
                </li>
                <li>{!! trans('db.dayInfo.html') !!}</li>
            </ul>
            <div class="clearfix"></div>
        </div>

        <div class="calendar-times">
            @foreach($calendarTimes as $i=>$time)
                <div data-time="{{ $time['key'] }}" class="calendar-time {{ ($time['busy'])?'busy-time':'free-time' }}">
                    <div>
                        <span>{{ $time['data'] }}</span>
                        @if(!$time['busy']) {{ $time['price'] }} Eur @else <br /> @endif
                    </div>
                </div>
            @endforeach
            <div class="clearfix"></div>
        </div>
            <div class="col-md-12">
                <span class="players-notice float-right">{!! $extra_text !!}</span>
            </div>
        <div class="reservation-price" data-reservation style="display:none">
            <div class="reservation-price-info">
                <div class="price">KAINA: <span data-reservation-price> - </span></div>
                <div class="time">Žaidimo laikas: <span data-reservation-timeString> - </span></div>
                <div class="time time-mini">Poilsio zona: <span data-reservation-timeZone> - </span></div>
                <div class="d-none" data-reservation-error-help>{!! trans('db.reservationErrorHep.html') !!}</div>
                <div class="error" style="display: none" data-reservation-error></div>
            </div>
            <div class="">
                <a href="#" class="btn disabled" data-reservation-btn>Rezervuoti</a>
            </div>
        </div>
    </div>

    <article class="d-sm-block d-md-none">
        <h2>{{ $pageItem->name }}</h2>
        <div class="room-info">
            <p>{{ $pageItem->address }}</p>
            <p>Tel. <a href="tel:{{ $pageItem->phone }}">{{ $pageItem->phone }}</a></p>
            <p>El.p.: <a href="mailto:{{ $pageItem->address }}">{{ $pageItem->email }}</a></p>
        </div>
        {!! $pageItem->body !!}
    </article>

    <div class="clearfix"></div>
</div>