<?php

namespace App\Http\Controllers\Frontend;

use App;
use App\CustomersShare;
use App\Http\Requests\ResetRequest;
use App\Invitation;
use App\InvitationsRecipient;
use App\Notifications\CustomerNotification;
use App\Plugin;
use App\ReservationHelper;
use App\Setting;
use Auth;
use Hash;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Support\Facades\Password;
use Mail;
use Illuminate\Http\Request;

use App\Customer;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\CustomerRequest;
use App\Http\Requests\CustomerForgotRequest;


class CustomerController extends App\Http\Controllers\Controller
{
    use ThrottlesLogins;

    public function username() {
        return 'email';
    }

    public function loginStore(LoginRequest $request)
    {
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }
        if (Auth::guard('customer')->attempt([
            'email' => $request->input("email"), 'password' => $request->input("password")
        ], true))
        {
            $this->clearLoginAttempts($request);
            if($request->input('ajax') == 1) {
                return response()->json([
                    'status' => 'success', 'loggedCustomer' => \Auth::guard('customer')->user()->toArray()
                ]);
            } elseif($request->input('ajax') == 2) {
                return response()->json([
                    'status' => 'success', 'link' => url('/')
                ]);
            }
            $customerHelper = new App\CustomerHelper();
            $customerPages = $customerHelper->getModuleCategories();
            return redirect($customerPages['affiliate']->category_link);
        }
        $this->incrementLoginAttempts($request);
        if($request->has('ajax')) {
            return response()->json(['status' => 'failed', 'errors' => ['Blogi prisijungimo duomenys']]);
        }
        return redirect()->back()->withInput()->with('error', 'Blogi prisijungimo duomenys');
    }

    public function registerStore(CustomerRequest $request)
    {
        $item = Customer::create($request->all());
        $item->password = Hash::make($request->input("password"));
        $item->save();
        if($item->newsletter == 1) {
            Plugin::addMailerLiteSubscriber($item->email, $item->name);
        }
        $body = str_replace(
            ['[email]', '[password]'],
            [$item->email, $request->input("password")],
            trans('db.registerLetter.html')
        );
        $item->notify(new CustomerNotification('Registracija', $body, 'Prisijungti', url('/')));
        $this->newClientNotify($item);
        Auth::guard('customer')->loginUsingId($item->id);
        if($request->input('ajax') == 2) {
            return response()->json([
                'status' => 'success', 'link' => url('/')
            ]);
        }
        if($request->input('ajax') == 1) {
            return response()->json([
                'status' => 'success', 'loggedCustomer' => \Auth::guard('customer')->user()->toArray()
            ]);
        }
        $customerHelper = new App\CustomerHelper();
        $customerPages = $customerHelper->getModuleCategories();
        return redirect($customerPages['affiliate']->category_link);
    }

    private function newClientNotify($customer) {
        $email = strip_tags((Setting::find(9))?Setting::find(9)->body:'');
        //$email = 'sesima18@gmail.com';
        $name = env('MAIL_FROM_NAME');
        $data = ['customer' => $customer];
        Mail::send('emails.newClientNotify', $data, function($message) use ($email, $name)
        {
            $message->to($email, $name)->subject('Naujas klientas');
        });
    }

    //site. profile
    public function profileStore(CustomerRequest $request)
    {
        $item = Auth::guard('customer')->user();
        if($item) {
            $item->update($request->all());
            if ($request->input("password") != "") {
                $item->password = Hash::make($request->input("password"));
                $item->save();
            }
            return redirect()->back()->with('message', 'Informacija atnaujinta');
        }
        return redirect('/');
    }

    public function reminderStore(CustomerForgotRequest $request)
    {
        $item = Customer::where("email", $request->input("email"))->first();
        if ($item) {
            $customerHelper = new App\CustomerHelper();
            $customerPages = $customerHelper->getModuleCategories();
            $token = Password::broker('customers')->createToken($item);
            $link = url($customerPages['reset']->category_link . '?token=' . $token . '&email=' . $item->email);
            $body = str_replace('[link]', '<a href="'.$link.'">'.$link.'</a>',  trans('db.forgotLetter.html'));
            $item->notify(new CustomerNotification('Pamiršau slaptažodį', $body, 'Pakeisti', $link));
            return redirect()->back()->with('message', 'Laikas išsiųstas.');
        }
        return view('site.customers.forgot');
    }

    public function resetStore(ResetRequest $request)
    {
        $data['reset_token'] = $request->input('reset_token');
        $user = Customer::where('email', $request->input('email'))->first();
        if($user) {
            if (!Password::broker('customers')->tokenExists($user, $data['reset_token'])) {
                return redirect()->back()->with('error', $data['error']);
            }
        } else {
            return redirect()->back()->with('error', 'Tokio el. pašto nėra');
        }
        $user->password = Hash::make($request->input("password"));
        $user->save();
        return redirect()->back()->with('message', 'Slaptažodis sėkmingai pakeistas.');
    }

    public function reservationCancel(Request $request) {
        $reservationHelper = new ReservationHelper();
        $reservationOrder = $reservationHelper->getReservationFromUrl($request->input('reservaion_id'));
        $customer = Auth::guard('customer')->user();
        if($reservationOrder && $customer->id == $reservationOrder->customer_id) {
            $reservationHelper->cancelReservation($reservationOrder, $request->input('cancel_comment'));
            return redirect()->back()->with('message', 'Informuojame, kad Jūsų rezervacija buvo sėkmingai atšaukta.
            El. paštu išsiuntėme Jums detalią atšaukto vizito informaciją.');
        }
        return redirect()->back()->with('error', 'Tokios rezervacijos nėra.');
    }

    public function reservationInvitationView($reservationId = 0) {
        $reservationHelper = new ReservationHelper();
        $reservationOrder = $reservationHelper->getReservationFromUrl($reservationId);
        $customer = Auth::guard('customer')->user();
        if(!$reservationOrder || $customer->id != $reservationOrder->customer_id) {
            return view('site/customers/reservationInvitations', ['item' => NULL]);
        }
        return view('site/customers/reservationInvitations', ['item' => $reservationOrder]);
    }

    public function reservationInvitation(Request $request) {
        $reservationHelper = new ReservationHelper();
        $reservationOrder = $reservationHelper->getReservationFromUrl($request->input('reservaion_id'));
        if($reservationOrder && Auth::guard('customer')->user()->id == $reservationOrder->customer_id) {
            $hasOnePhone = FALSE;
            $phoneError = FALSE;
            $phoneNameError = FALSE;
            foreach($request->input('recipients_phones') as $key => $one) {
                if(!empty($one)) {
                    $hasOnePhone = TRUE;
                    if (substr($one, 0, 4) != "+370" || strlen($one) != 12) {
                        $phoneError = TRUE;
                        //$rules['recipients_phones['.$key.']'] = 'required|regex:/^[0-9+ ]{20}/';
                    }
                    if($request->input('sender') == 1 && empty($request->input('recipients_names')[$key])) {
                        $phoneNameError = TRUE;
                    }
                }
            }
            $rules = [
                'sender' => 'required',
                'inviter' => 'required',
                'type' =>  'required',
            ];
            if(!$hasOnePhone) {
                $rules['recipients_phones_fake'] = 'required';
            }
            if($phoneError) {
                $rules['recipients_phones_format'] = 'required';
            }
            if($phoneNameError) {
                $rules['recipients_names_format'] = 'required';
            }
            if($request->input('type') == 1) {
                $rules['sending_time'] = 'required|date_format:H:i';
                $rules['sending_date'] = 'required|date_format:Y/m/d';
            }
            $validator = \Validator::make(
                $request->all(),
                $rules,
                [
                    'recipients_phones_fake.required' => 'Turite įrašyti bent vieną gavėją',
                    'recipients_phones_format.required' => 'Vienas iš pateiktų gavėjų tel. nr. netinkamu formatu. 
                    Turi būti +370...',
                    'recipients_names_format.required' => 'Visi adresatai turi turėti vardą',
                ],
                [
                    'inviter' => 'Kvietėjo vardas',
                    'sender' => 'Kvietimo tipas',
                    'type' => 'Kvietimus išsiųsti',
                    'sending_date' => 'Nurodytu laiku data',
                    'sending_time' => 'Nurodytu laiku laikas',
                ]
            );
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'errors' => $validator->errors()]);
            }
            $invitation = $reservationOrder->invitations()->first();
            if(!$invitation) {
                $invitation = Invitation::create($request->all());
                $reservationOrder->invitations()->save($invitation);
            } else {
                $invitation->update($request->all());
                $invitation->recipients()->delete();
            }
            foreach ($request->input('recipients_phones') as $key => $one) {
                if(!empty($one)) {
                    $name = isset($request->input('recipients_names')[$key]) ? $request->input('recipients_names')[$key] : '';
                    $recipient = InvitationsRecipient::create(['phone' => $one, 'name' => $name]);
                    $invitation->recipients()->save($recipient);
                    if ($request->input('type') == 0) {
                        Plugin::sendSms(false, false, $recipient->phone, $recipient->invitationSms);
                    }
                }
            }
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'failed', 'errors' => ['core' => 'Tokios rezevacijos nėra.']]);
    }

    public function reservationInvitationCancel(Request $request) {
        $reservationHelper = new ReservationHelper();
        $reservationOrder = $reservationHelper->getReservationFromUrl($request->input('reservaion_id'));
        if($reservationOrder && Auth::guard('customer')->user()->id == $reservationOrder->customer_id) {
            $reservationOrder->invitations()->first()->delete();
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'failed', 'errors' => ['core' => 'Tokios rezevacijos nėra.']]);
    }

    public function shareAffiliate(Request $request) {
        $item = Auth::guard('customer')->user();
        if($item) {
            $rules = [];
            $phonesError = FALSE;
            $emailsError = FALSE;
            if(empty($request->input('phones')) && empty($request->input('emails'))) {
                $rules['phones_emails'] = 'required';
            }
            if(!empty($request->input('phones'))) {
                foreach(explode(';', $request->input('phones')) as $one) {
                    $one = trim($one);
                    if (substr($one, 0, 4) != "+370" || strlen($one) != 12) {
                        $phonesError = TRUE;
                    }
                }
            }
            if(!empty($request->input('emails'))) {
                foreach(explode(';', $request->input('emails')) as $one) {
                    $one = trim($one);
                    if (!filter_var($one, FILTER_VALIDATE_EMAIL)) {
                        $emailsError = TRUE;
                    }
                }
            }
            if($phonesError) {
                $rules['phones_format'] = 'required';
            }
            if($emailsError) {
                $rules['emails_format'] = 'required';
            }
            $validator = \Validator::make(
                $request->all(),
                $rules,
                [
                    'phones_emails.required' => 'Turite įrašyti bent vieną sms arba el pašto gavėją.',
                    'phones_format.required' => 'Ne visi pateikti telefonai yra tinkamu formatu. 
                    Turi būti +370... Skirtingi gavėjai turi būti atskirti kabliataškiu (;)',
                    'emails_format.required' => 'Ne visi pateikti el. paštai yra tinkamu formatu. Skirtingi gavėjai turi būti atskirti kabliataškiu (;)',
                ]
            );
            if ($validator->fails()) {
                return response()->json(['status' => 'failed', 'errors' => $validator->errors()]);
            }
            if(!empty($request->input('phones'))) {
                foreach(explode(';', $request->input('phones')) as $one) {
                    $one = trim($one);
                    CustomersShare::create(['customer_id' => $item->id, 'type' => 0, 'value' => $one]);
                    Plugin::sendSms(false, false, $one,
                        str_replace(['[link]', '[inviter]'], [url($item->activeAffiliate->link), $item->FullName], trans('db.shareSms'))
                    );
                }
            }
            if(!empty($request->input('emails'))) {
                foreach (explode(';', $request->input('emails')) as $one) {
                    $one = trim($one);
                    CustomersShare::create(['customer_id' => $item->id, 'type' => 1, 'value' => $one]);
                    $link = url($item->activeAffiliate->link).'?utm_source=SMS%20biuras&utm_medium=SMS&utm_campaign='.$item->activeAffiliate->slug;
                    $body = str_replace(
                        ['[link]', '[inviter]'],
                        [$link, $item->FullName],
                        trans('db.shareEmail.html')
                    );
                    $item->email = $one;
                    $item->notify(new CustomerNotification($item->FullName.' dalinasi nuolaidos kodu.', $body, 'Mano nuoroda', $link));
                }
            }
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'failed', 'errors' => ['core' => 'Klaida.']]);
    }

    public function createAffiliate() {
        $customer = Auth::guard('customer')->user();
        if($customer && !$customer->activeAffiliate) {
            App\CustomersMoney::addCustomerExpiredMoney($customer);
            $code = str_random(10);
            $code2 = str_random(10);
            $affiliate = App\CustomersAffiliate::create(['slug' => $code, 'balance_code' => $code2]);
            $customer->affiliates()->save($affiliate);
            return redirect()->back()->with('affiliateSuccessMessage', 'OK');
        }
    }
}