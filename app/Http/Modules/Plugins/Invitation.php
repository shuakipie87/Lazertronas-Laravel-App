<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = ['inviter', 'type', 'sending_date', 'sending_time', 'sender'];

    //RALATIONSHIPS. one calendar has many prices
    public function recipients()
    {
        return $this->hasMany('App\InvitationsRecipient');
    }

    public function reservation()
    {
        return $this->belongsTo('App\Reservation');
    }

    public function getSendingDateShortAttribute()
    {
        return str_replace('-', '/', $this->sending_date);
    }

    public function getSendingTimeShortAttribute()
    {
        return substr($this->sending_time, 0, 5);
    }

    public function getIsPastAttribute()
    {
        if ($this->type == 0) {
            $data = $this->created_at;
        } else {
            $data = Carbon::createFromFormat('Y-m-d H:i:s', $this->sending_date . ' ' . $this->sending_time);
        }
        return $data->isPast();
    }
}