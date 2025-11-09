<?php
namespace App;

use Carbon\Carbon;
use Validator;

class ReservationValidation {

    public function getValidationErrors($request, $checkInterval = true, $orderReservationId = null, $admin = false) {
        $data = $request->all();
        if(isset($data['calendar_id'])) {
            $calendarId = $data['calendar_id'];
        } elseif(isset($data['calendarId'])) {
            $calendarId = $data['calendarId'];
        } else {
            $calendarId = null;
        }
        if(isset($data['data'])) {
            $selectedDate = $data['data'];
        } elseif(isset($data['selectedDate'])) {
            $selectedDate = $data['selectedDate'];
        } else {
            $selectedDate = null;
        }
        if(isset($data['time_from']) && isset($data['time_to'])) {
            $selectedTimes = [$data['time_from'], $data['time_to']];
        } elseif(isset($data['calendarId'])) {
            $selectedTimes = $data['selectedTimes'];
        } else {
            $selectedTimes = [];
        }
        $reservationHelper = new ReservationValidation();
        if(!$reservationHelper->validationFields($calendarId, $selectedDate, $selectedTimes)) {
            return ['Netinkamai pasirinktas laikas', 'validationFields'];
        }
        if(!$reservationHelper->validationTimesCount($selectedDate, $selectedTimes)) {
            return ['Trumpiausia pasirenkama žaidimo trukmė – 1 val.', 'validationTimesCount'];
        }
        if(!$admin and !$reservationHelper->validationToday($selectedDate)) {
            return ['Dėl rezervacijų tą pačią dieną, prašome susisiekti nurodytu telefonu.', 'validationToday'];
        }
        if (!$reservationHelper->validationTimesInterval($selectedDate, $selectedTimes) && $checkInterval) {
            return ['Jūsų pažymėti laikai sudaro dvi skirtingas rezervacijas. Norėdami rezervuoti du atskirus žaidimo 
                    laikus - užskaymus darykite atskirai po vieną.', 'validationTimesInterval'];
        } else if(!$checkInterval and $selectedTimes[0] == last($selectedTimes)) {
            return ['Per mažas tarpas tarp rezerevacijos pradžios ir pabaigos', 'validationTimesInterval'];
        }
        if(!$reservationHelper->validationHasFreeTime($calendarId, $selectedDate, $selectedTimes, false, $orderReservationId)) {
            return ['Dėmesio! Jūsų pasirinktas laikas jau užimtas arba lieka per mažas tarpas iki kitos rezervacijos', 'validationHasFreeTime'];
        }
        if(!$reservationHelper->validationIsTimeAfterPerfect($calendarId, $selectedDate, $selectedTimes)) {
            //return ['COL', 'validationHasFreeTime'];

            $validationWeekdays = $reservationHelper->validationWeekdays($calendarId, $selectedDate, $selectedTimes);
            if(!empty($validationWeekdays) and !in_array($orderReservationId, [129, 135])) { //fake validation bug fix
                return ['Atleiskite, kitą žaidimą galite rezervuoti tik nuo '.$validationWeekdays, 'validationWeekdays'];
            }
            $validationWeekdaysBefore = $reservationHelper->validationWeekdaysBefore($calendarId, $selectedDate, $selectedTimes);
            if(!empty($validationWeekdaysBefore) and !in_array($orderReservationId, [135, 133])) { //fake validation bug fix
                return ['Atleiskite, kitas žaidimas privalo baigtis iki '.$validationWeekdaysBefore, 'validationWeekdaysBefore'];
            }
            $validationWeekdaysBeforeStart = $reservationHelper->validationWeekdaysBeforeStart($calendarId, $selectedDate, $selectedTimes);
            if(!empty($validationWeekdaysBeforeStart) and !in_array($orderReservationId, [135, 133])) { //fake validation bug fix
                return ['Atleiskite, kitą žaidimą galite rezervuoti tik nuo '.$validationWeekdaysBeforeStart, 'validationWeekdaysBeforeStart'];
            }
        }
        return null;
    }

    /**
     * Validate selected data and times format
     *
     * @param null $calendarId
     * @param null $selectedDate
     * @param null $selectedTimes
     *
     * @return bool
     */
    public function validationFields($calendarId, $selectedDate = null, $selectedTimes = null) {
        $validator = Validator::make(
            ['calendarId' => $calendarId, 'selectedDate' => $selectedDate, 'selectedTimes' => $selectedTimes],
            ['calendarId' => 'required|exists:calendars,id', 'selectedDate' => 'required|date_format:Y-m-d', 'selectedTimes' => 'required|array']
        );
        if ($validator->fails()) {
            return FALSE;
        }
        foreach ($selectedTimes as $selectedTime) {
            $validator = Validator::make(
                ['selectedTime' => $selectedTime],
                ['selectedTime' => 'required|date_format:H:i']
            );
            if ($validator->fails()) {
                return FALSE;
            }
        }
        return TRUE;
    }
    /**
     * Validate selected times: selected at least 2 and without break
     *
     * @param string $selectedDate
     * @param array $selectedTimes
     *
     * @return bool
     */
    public function validationTimesCount($selectedDate, $selectedTimes) {
        if(count($selectedTimes) < 2) {
            return FALSE;
        }
        return TRUE;
    }
    public function validationToday($selectedDate) {
        if($selectedDate == Carbon::today()->format('Y-m-d')) {
            return FALSE;
        }
        return TRUE;
    }
    public function validationTimesInterval($selectedDate, $selectedTimes) {
        sort($selectedTimes);
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.$selectedTimes[0]);
        $endTime = $startTime->addMinutes((count($selectedTimes)-1)*30)->format('H:i');
        if($endTime=='00:00') {
            $endTime = '23:59';
        }
        if(last($selectedTimes) != $endTime) {
            return FALSE;
        }
        return TRUE;
    }

    public function getValidationReservations($calendarId) {
        $calendarIds = [$calendarId];
        if($calendarId == 9 || $calendarId == 10) {
            $calendarIds[] = 11;
        } elseif($calendarId == 11) {
            $calendarIds = array_merge($calendarIds, [9,10]);
        }
        return Reservation::whereIn('calendar_id', $calendarIds);
    }

    public function validationWeekdays($calendarId, $selectedDate, $selectedTimes) {
        sort($selectedTimes);
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.$selectedTimes[0]);
        //if($startTime->format('N') > 5) {
        $calendar = Calendar::find($calendarId);
        $otherReservation = $this->getValidationReservations($calendarId)->where('data', $selectedDate)
            ->where('time_to', '<=', $selectedTimes[0])->whereIn('status', [Reservation::STATUS_PAID, Reservation::STATUS_CACHE])
            ->orderBy('time_to', 'DESC')->first();
        $time_90 = ($calendar->time_for_cleanup==1)?90:60;
        $time_120 = ($calendar->time_for_cleanup==1)?120:90;
        $time_210 = ($calendar->time_for_cleanup==1)?210:150;
        if($otherReservation) {
            $otherReservationTime = Carbon::createFromFormat('Y-m-d H:i', $otherReservation->data.' '.$otherReservation->TimeToShort);
            $diffOtherReservationTime = $startTime->diffInMinutes($otherReservationTime);
            if(
                ($diffOtherReservationTime > $time_90 AND $diffOtherReservationTime < $time_210)
                || ($calendar->time_for_cleanup==1 AND in_array($diffOtherReservationTime, [300]))
            ) {
                // 300 - lieka - 7 laukai
                return $otherReservationTime->addMinutes($time_90)->format('H:i').' arba '.
                    $otherReservationTime->addMinutes($time_120)->format('H:i').' arba '.
                    $otherReservationTime->addMinutes($time_120)->format('H:i');
            }
        }
        //}
        return null;
    }
    public function validationWeekdaysBefore($calendarId, $selectedDate, $selectedTimes) {
        sort($selectedTimes);
        $endTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.last($selectedTimes));
        $otherReservation = $this->getValidationReservations($calendarId)->where('data', $selectedDate)
            ->where('time_to', '>=', $selectedTimes[0])->whereIn('status', [Reservation::STATUS_PAID, Reservation::STATUS_CACHE])
            ->orderBy('time_to', 'ASC')->first();
        $calendar = Calendar::find($calendarId);
        $time_90 = ($calendar->time_for_cleanup==1)?90:60;
        $time_120 = ($calendar->time_for_cleanup==1)?120:90;
        $time_210 = ($calendar->time_for_cleanup==1)?210:180;
        if($otherReservation) {
            $otherReservationTime = Carbon::createFromFormat('Y-m-d H:i', $otherReservation->data.' '.$otherReservation->TimeFromShort);
            $diffOtherReservationTime = $endTime->diffInMinutes($otherReservationTime);
            if(
            ($diffOtherReservationTime > $time_90 AND $diffOtherReservationTime < $time_210)
            ) {
                return $otherReservationTime->subMinutes($time_210)->format('H:i').' arba lygiai '.
                    $otherReservationTime->addMinutes($time_120)->format('H:i');
            }
        }
        return null;
    }

    public function validationWeekdaysBeforeStart($calendarId, $selectedDate, $selectedTimes) {
        sort($selectedTimes);
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.$selectedTimes[0]);
        $otherReservation = $this->getValidationReservations($calendarId)->where('data', $selectedDate)
            ->where('time_to', '>=', $selectedTimes[0])->whereIn('status', [Reservation::STATUS_PAID, Reservation::STATUS_CACHE])
            ->orderBy('time_to', 'ASC')->first();
        $calendar = Calendar::find($calendarId);
        $time_90 = ($calendar->time_for_cleanup==1)?90:60;
        $time_120 = ($calendar->time_for_cleanup==1)?120:90;
        $time_210 = ($calendar->time_for_cleanup==1)?210:180;
        if($otherReservation) {
            $otherReservationTime = Carbon::createFromFormat('Y-m-d H:i', $otherReservation->data.' '.$otherReservation->TimeFromShort);
            $diffOtherReservationTime = $startTime->diffInMinutes($otherReservationTime);
            if(
            ($calendar->time_for_cleanup==1 AND in_array($diffOtherReservationTime, [270,300,330]))
            ) {
                return $otherReservationTime->subMinutes(360)->format('H:i').' arba '.
                    $otherReservationTime->addMinutes(120)->format('H:i').' arba '.
                    $otherReservationTime->addMinutes(120)->format('H:i');
            }
        }
        return null;
    }
    /**
     * Validate selected times is not other reservations is that time and is not too late
     *
     * @param $calendarId
     * @param $selectedDate
     * @param $selectedTimes
     * @param $plusTimeAdded
     *
     * @return bool
     */
    public function validationHasFreeTime($calendarId, $selectedDate, $selectedTimes, $plusTimeAdded = false, $orderReservationId = 0) {
        sort($selectedTimes);
        $endTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.last($selectedTimes));
        $lastTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' 23:00');
        if($endTime > $lastTime) {
            //return FALSE;
        }
        $calendar = Calendar::find($calendarId);
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.$selectedTimes[0])
            ->subMinutes(($calendar->time_for_cleanup==1)?61:31)->format('H:i:s');
        if($plusTimeAdded) {
            $endTimeWithPlusTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate . ' ' . last($selectedTimes))
                ->addMinutes(1)
                ->format('H:i');
        }else {
            $endTimeWithPlusTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate . ' ' . last($selectedTimes))
                ->addMinutes(($calendar->time_for_cleanup==1)?61:31)->format('H:i');
        }
        if($endTimeWithPlusTime == '00:01') {
            $endTimeWithPlusTime = '23:59';
        }
        $otherReservations = $this->getValidationReservations($calendarId)->where('data', $selectedDate)
            ->where(function($query) use ($startTime, $endTimeWithPlusTime){
                $query->where(function($query) use ($startTime, $endTimeWithPlusTime) {
                    $query->where('time_from', '<', $startTime);
                    $query->where('time_to', '>', $startTime);
                });
                $query->orwhere(function($query) use ($startTime, $endTimeWithPlusTime){
                    $query->where('time_from', '<', $endTimeWithPlusTime);
                    $query->where('time_to', '>', $endTimeWithPlusTime);
                });
                $query->orwhereBetween('time_from', [$startTime, $endTimeWithPlusTime]);
                $query->orWhereBetween('time_to', [$startTime, $endTimeWithPlusTime]);
            })->whereIn('status', [Reservation::STATUS_PAID, Reservation::STATUS_CACHE])->where('id', '!=', $orderReservationId);
        //echo $startTime.'-'.$endTimeWithPlusTime;
        //exit;
        // echo $otherReservations->first()->id;
        //echo $otherReservations->count();
        //exit;
        if($otherReservations->count() > 0) {
            return FALSE;
        }
        return TRUE;
    }
    /**
     * Validate selected times is not other reservations is that time and is not too late
     *
     * @param $calendarId
     * @param $selectedDate
     * @param $selectedTimes
     * @param $plusTimeAdded
     *
     * @return bool
     */
    public function validationIsTimeAfterPerfect($calendarId, $selectedDate, $selectedTimes) {
        sort($selectedTimes);
        $calendar = Calendar::find($calendarId);
        $endTime = Carbon::createFromFormat('Y-m-d H:i', $selectedDate.' '.last($selectedTimes))
            ->addMinutes(($calendar->time_for_cleanup==1)?60:30);
        $otherReservation = $this->getValidationReservations($calendarId)->where('data', $selectedDate)
            ->where('time_to', '>=', $selectedTimes[0])->whereIn('status', [Reservation::STATUS_PAID, Reservation::STATUS_CACHE])
            ->orderBy('time_to', 'ASC')->first();
        $perfectTime = ($calendar->time_for_cleanup==1)?150:120;
        if($otherReservation) {
            $otherReservationTime = Carbon::createFromFormat('Y-m-d H:i', $otherReservation->data.' '.$otherReservation->TimeFromShort);
            $diffOtherReservationTime = $endTime->diffInMinutes($otherReservationTime);
            if($diffOtherReservationTime == $perfectTime) {
                return TRUE;
            }
        }
        return FALSE;
    }

}