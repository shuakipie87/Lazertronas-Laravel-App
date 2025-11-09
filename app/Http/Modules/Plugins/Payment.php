<?php

namespace App;

use Beenet\Opay\OpayManager;
use Illuminate\Database\Eloquent\Model;
use WebToPay_Factory;

class Payment extends Model
{

    protected $fillable = ['name', 'code', 'photo'];

    public function getImgAttribute()
    {
        return "<img src='" . $this->photo . "' alt='" . $this->name . "' />";
    }
}

class PaymentHelper
{
    public function preparePayseraPayment($order, $orderType = 'reservation') {
        if($orderType == 'gift') {
            $options['accepturl'] = action('Frontend\GiftController@orderSuccess', $order->id);
            $options['cancelurl'] = action('Frontend\GiftController@orderCancel', $order->id);
        } else {
            $options['accepturl'] = action('Frontend\CalendarController@orderSuccess', $order->id);
            $options['cancelurl'] = action('Frontend\CalendarController@orderCancel', $order->id);
        }
        $options['p_email'] = $order->email;
        $payment_data = [
            'projectid'     => config('paysera.projectid'),
            'sign_password' => config('paysera.sign_password'),
            'currency'      => config('paysera.currency'),
            'country'       => config('paysera.country'),
            'test'          => (in_array($options['p_email'], ['info@beenet.lt', 'judita@orca.lt', 'sesima18@gmail.com']))?1:config('paysera.test'),
            'version'       => '1.6',
            'orderid'       => $order->id,
            'amount'        => intval($order->total*100),
            'payment'       => $order->payment->code
        ];
        if($orderType === 'gift') {
            $payment_data['callbackurl'] = env('APP_URL').'/gift/callback';
        } else {
            $payment_data['callbackurl'] = route('artme.paysera.callback');
        }
        $data = array_merge($payment_data, $options);
        if (!isset($data['sign_password']) || !isset($data['projectid'])) {
            throw new \WebToPayException('sign_password or projectid is not provided');
        }
        $password = $data['sign_password'];
        $projectId = $data['projectid'];
        unset($data['sign_password']);
        unset($data['projectid']);
        $factory = new WebToPay_Factory(array('projectId' => $projectId, 'password' => $password));
        return $factory->getRequestBuilder()->buildRequestUrlFromData($data);
    }

    public function prepareOpayPayment($order, $orderType = 'reservation') {
        $opayManager = new OpayManager();
        $configGift = ($orderType=='gift')?'_gift':'';
        $options = [
            'redirect_url' => config('opay.redirect_url'.$configGift).$order->id,
            'c_email' => $order->email,
            'web_service_url' => config('opay.web_service_url'.$configGift)
        ];
        if($order->payment) {

            $options['pass_through_channel_name'] = $order->payment->code;
        }
        $total = (in_array($order->emai, ['info@beenet.lt', 'judita@orca.lt', 'sesima18@gmail.com']))?0.01:$order->total;
        return $opayManager->getPaymentFrom($order->id, $total, $options);
    }
}