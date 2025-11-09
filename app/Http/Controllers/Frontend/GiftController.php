<?php

namespace App\Http\Controllers\Frontend;

use App\Discount;
use App\Gift;
use App\GiftsInfo;
use App\Notifications\GiftNotification;
use App\PaymentHelper;
use App\Setting;
use Artme\Paysera\Facades\Paysera;
use Beenet\Opay\OpayManager;
use Illuminate\Http\Request;
use WebToPay_Factory;

class GiftController extends \App\Http\Controllers\Controller

{
    /**
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */

    public function store(Request $request)
    {

        $rules = [
            'name' => 'required',
            'template' => 'required|in:1,2',
            'phone' => 'required|size:12|regex:/(^[0-9+ ]+$)+/',
            'email' => 'required|email',
            'rules' => 'accepted',
            'total' => 'required|exists:gifts_infos,id',
            'payment_id' => 'required'

        ];
        if (substr($request->input('phone'), 0, 4) != "+370") {
            $rules['phone'] = 'required|regex:/^[0-9+ ]{20}/';
        }
        $validator = \Validator::make(
            $request->all(),
            $rules,
            [
                'total.exists' => 'Pasirinkite dovanų kupono sumą',
                'template.in' => 'Pasirinkite kupono dizainą',
                'payment_id.required' => 'Pasirinkite mokėjimo būdą'
            ]
        );
        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->errors()->all()]);
        }
        $data = $request->all();
        $data['gifts_info_id'] = $data['total'];
        $giftsInfo = GiftsInfo::find($data['gifts_info_id']);
        $data['total'] = $giftsInfo->price;
        $order = Gift::create($data);
        $paymentHelper = new PaymentHelper();
        if($order->payment && $order->payment->type==1) {
            $url = $paymentHelper->prepareOpayPayment($order, 'gift');
            $type = 1;
            return response()->json([
                'status' => 'success', 'link' => $url['link'], 'type' => $type, 'form' => $url['form']
            ]);
        }
        $url = $paymentHelper->preparePayseraPayment($order, 'gift');
        $type = 0;
        return response()->json(['status' => 'success', 'link' => $url, 'type' => $type]);

    }

    public function orderSuccess($orderId = null)
    {
        return redirect(action('Frontend\IndexController@index'))->with('giftOrder', $orderId);

    }

    public function orderCancel($orderId = null)
    {
        return redirect(action('Frontend\IndexController@index'))->with('giftOrder', $orderId);
    }

    public function finishOrder($orderId) {
        $reservation = Gift::find($orderId);
        if($reservation->status != Gift::STATUS_PAID) {
            $code = substr(sha1(rand()), 0, 10);
            $discount = Discount::create([
                'code' => $code,
                'size' => $reservation->info->price,
                'count_max' => 1,
                'active_from' => $reservation->created_at->format('Y-m-d'),
                'active_to' => $reservation->created_at->addYear()->format('Y-m-d'),
                'weekdays' => 'N;',
                'type' => 1
            ]);

            $reservation->update(['status' => Gift::STATUS_PAID, 'discount_id' => $discount->id]);

            $pdf = GiftsInfo::getPdf($reservation->id);
            $subject = 'Dovanų kuponas';
            $body = 'Užsakytas dovanų kuponas';
            $reservationOrder = clone $reservation;
            //$reservation->email = strip_tags(Setting::find(9)->body);
            $reservation->notify(new GiftNotification($reservationOrder, $subject, $body, $pdf));
        }

    }

    //payment provider callback
    public function paymentProviderCallback(Request $request) {
        //Opay provider
        try {
            $opayManager = new OpayManager();
            $data = $opayManager->getPaymentCallback($request);
            if (isset($data['order_nr'])) {
                $this->finishOrder($data['order_nr']);
                echo "OK opay";
                return;
            }
        } catch (\Exception $e) {
        }
        //paysera provider
        try {
            $data = Paysera::parsePayment($request);
            if (isset($data['orderid'])) {
                $this->finishOrder($data['orderid']);
                echo "OK";
                return;
            }
        } catch (\Exception $e) {
        }
        throw new \Exception('No payment provider gift');
    }
}