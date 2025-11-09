<?php



namespace App;



use Illuminate\Database\Eloquent\Model;



/**

 * Class Plugin

 * @package App

 */

class Plugin extends Model

{

    /**

     * Get url attribute [$item->url]

     *

     * @return string

     */

    protected function getUrlAttribute()

    {

        return strtolower($this->slug);

    }



    /**

     * Checks is plugin set

     *

     * @param $pluginSlug

     *

     * @return bool

     */

    public function isPluginSet($pluginSlug)

    {

        $plugin = Plugin::where('slug', $pluginSlug)->first();

        return ($plugin) ? TRUE : FALSE;

    }





    static function sendSms($reservation, $info = false, $phone = null, $message = null)

    {

        $url = 'https://dashboard.bulksms.link/api-v1';



        $apiKey = env('BULKSMS_API_KEY');



        $from = 'Lazertronas';



        $to = ($phone) ? $phone : $reservation->phone;



        //$to = '+37062147322';



        if (!$message) {

            if ($info) {

                if (!empty($reservation->calendar->sms_text)) {

                    $message = str_replace(

                        ['[data]', '[time]', '[relax_time]', '[room_address]', '[room_phone]'],

                        [$reservation->data, $reservation->InfoTimeString, $reservation->RelaxTimeString, $reservation->calendar->address, $reservation->calendar->phone],

                        $reservation->calendar->sms_text

                    );

                } else {

                    $message = 'Sveiki, Jūsų rezervacija Lazertrone ' . $reservation->calendar->address . ' ' . $reservation->data . ' ' . $reservation->TimeFromShort .



                        '  sėkminga. Laukiame atvykstant. Dėl daugiau informacijos, kreipkitės tel. ' . $reservation->calendar->phone;

                }





            } else {

                $message = 'Sveiki, primename apie Jūsų žaidimo rezervaciją. Lauksime Jūsų atvykstant ' . $reservation->data .



                    ' laiku nuo ' . $reservation->TimeFromShort . ' adresu ' . $reservation->calendar->address;

            }



        }

        $link = $url . '?apikey=' . $apiKey . '&message=' . urlencode($message) . '&from=' . $from . '&to=' . $to;





        $ch = curl_init();



        curl_setopt($ch, CURLOPT_URL, $link);



        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);



        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);



        $data = curl_exec($ch);



        curl_close($ch);





        //echo '<pre>';



        //var_dump($data);



    }



    static function addMailerLiteSubscriber($email, $name) {

        $groupsApi = (new \MailerLiteApi\MailerLite(env('MAILERLITE_API')))->groups();

        $groupId = env('MAILERLITE_GROUP_ID', 104154890);

        $subscriber = [

            'email' => $email,

            'name' => $name

        ];

        $groupsApi->addSubscriber($groupId, $subscriber);

    }

}