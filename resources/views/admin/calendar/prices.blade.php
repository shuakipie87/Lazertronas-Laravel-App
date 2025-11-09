<div class="prices-rows">
    <h3>Kainos pagal laiką*</h3>
    <div class="col-md-4 col-sm-6" style="padding-left:0">
        @if(!isset($onlyDay)) <b>Darbo dienomis</b><br /> @endif
        <?php $defaultPrice = trans('db.calendarPriceDefault'); ?>
        @foreach($calendarTimes as $i=>$time)
            <div class="col-xs-6" style="padding: 0;margin-bottom: 5px">
                <div class="pull-left" style="margin-right: 5px">
                    {!! Form::label($time['key'], '', ['class'=>'control-label']) !!}
                </div>
                <div class="pull-left">
                    {!! Form::text(
                        'prices['.$time['key'].']',
                        (isset($item) and isset($item->pricesArray[$time['key'].':00']))?$item->pricesArray[$time['key'].':00']:old('prices['.$time['key'].']', $defaultPrice),
                        ['class'=>'form-control']
                    ) !!}
                </div>
                <div class="clearfix"></div>
            </div>
        @endforeach
        <div class="clearfix"></div>
    </div>
    @if(!isset($onlyDay))
        <div class="col-md-4 col-sm-6" style="padding-right:0">
            <b>Penktadieniais</b><br />
            <?php $defaultPrice = trans('db.calendarPriceDefault'); ?>
            @foreach($calendarTimes as $i=>$time)
                <div class="col-xs-6" style="padding: 0;margin-bottom: 5px">
                    <div class="pull-left" style="margin-right: 5px">
                        {!! Form::label($time['key'], '', ['class'=>'control-label']) !!}
                    </div>
                    <div class="pull-left">
                        {!! Form::text(
                            'prices_friday['.$time['key'].']',
                            (isset($item) and isset($item->pricesFridayArray[$time['key'].':00']))?$item->pricesFridayArray[$time['key'].':00']:old('prices['.$time['key'].']', $defaultPrice),
                            ['class'=>'form-control']
                        ) !!}
                    </div>
                    <div class="clearfix"></div>
                </div>
            @endforeach
            <div class="clearfix"></div>
        </div>
        <div class="col-md-4 col-sm-6" style="padding-right:0">
            <b>Savaitgaliais</b><br />
            <?php $defaultPrice = trans('db.calendarPriceDefault'); ?>
            @foreach($calendarTimes as $i=>$time)
                <div class="col-xs-6" style="padding: 0;margin-bottom: 5px">
                    <div class="pull-left" style="margin-right: 5px">
                        {!! Form::label($time['key'], '', ['class'=>'control-label']) !!}
                    </div>
                    <div class="pull-left">
                        {!! Form::text(
                            'prices_weekend['.$time['key'].']',
                            (isset($item) and isset($item->pricesWeekendArray[$time['key'].':00']))?$item->pricesWeekendArray[$time['key'].':00']:old('prices['.$time['key'].']', $defaultPrice),
                            ['class'=>'form-control']
                        ) !!}
                    </div>
                    <div class="clearfix"></div>
                </div>
            @endforeach
            <div class="clearfix"></div>
        </div>
    @endif
</div>
<div class="clearfix"></div>
<br />