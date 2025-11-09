<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class InvitationsRecipient extends Model
{
    protected $fillable = ['name', 'phone'];

    public function invitation()
    {
        return $this->belongsTo('App\Invitation');
    }


    static function invitationTemplate($reservation)
    {
        return str_replace(
            ['[name]', '[inviter]', '[data]', '[address]'],
            ['<span data-recipients-invitation-type-person>, (bus įrašyta automatiškai)</span>',
                '<span>(bus įrašyta automatiškai)</span>', '<b>' . $reservation->data . ' d. ' . $reservation->TimeFromShort . '</b>', '<b>' . $reservation->calendar->address . '</b>']
            , trans('db.invitationTemplate.html'));
    }

    public function getInvitationSmsAttribute()
    {
        $invitation = $this->invitation;
        $reservation = $invitation->reservation;
        return str_replace(
            ['[name]', '[inviter]', '[data]', '[address]'],
            [($invitation->sender==1)?', '.$this->name:'',
                $invitation->inviter, $reservation->data . ' d. ' . $reservation->TimeFromShort, $reservation->calendar->address]
            , trans('db.invitationTemplate'));
    }

    public function dayAfterReservation() {

    }

    public function monBeforeAffiliateExpires() {

    }
}