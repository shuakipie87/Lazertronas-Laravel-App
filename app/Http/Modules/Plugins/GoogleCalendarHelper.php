<?php


namespace App\Http\Modules\Plugins;


class GoogleCalendarHelper
{
    public function sendToGoogleCalendar($reservation, $setSpecCalendar = NULL) {
        //TEST LAZER
        //siauliai
        $calendarId = 'lazertronassiauliai@gmail.com';
        //kaunas
        if($reservation->calendar->city == 1) {
            //$this->calendarId = 'up8v49vq53obguqtjcv979pbq8@group.calendar.google.com';
            $calendarId = 'lazertronas@gmail.com';
        }
        if($reservation->calendar->city == 2) { //didzioji, mega
            $calendarId = 'scufo0572a36nl8jf6uma9qja4@group.calendar.google.com';
        }
        if($reservation->calendar->id == 10) { //mazoji
            $calendarId = 'a88kavfre3gd98gmfdc7vo6o0c@group.calendar.google.com';
        }
        if($reservation->calendar->id == 12) { //mazoji
            $calendarId = '39bfq0kkilp8gnoblr8c4dl84k@group.calendar.google.com';
        }
        if(!empty($setSpecCalendar)) {
            $calendarId = $setSpecCalendar;
        }
        if($reservation->time_to_form == '00:00' || $reservation->time_to_form == '00:30') {
            $tt = '23:59:00';
        } else {
            $tt = $reservation->time_to_form.':00';
        }

        // Players fee
        $players = '<br>Žaidėjai: ' . $reservation->players;


        $newEvent = new \Google_Service_Calendar_Event(array(
            'summary' => $reservation->name.' '.$reservation->phone,
            'description' => 'Suma: '.$reservation->total.'<br>El. paštas: '.$reservation->email. $players .'<br>Komentaras: '.$reservation->comment
                .'<br>'.action("ReservationController@edit", $reservation->id),
            'start' => array(
                'dateTime' => $reservation->data.'T'.$reservation->time_from,
                'timeZone' => 'Europe/Vilnius'
            ),
            'end' => array(
                'dateTime' => $reservation->data.'T'.$tt,
                'timeZone' => 'Europe/Vilnius'
            ),
        ));
        try {
            $client = $this->getClient();
            $service = new \Google_Service_Calendar($client);
            $service->events->insert($calendarId, $newEvent);
            $reservation->imported = 1;
        } catch (\Exception $e) {

        }
        $reservation->save();
    }
    public function getClient()
    {
        //const STDIN = '4/QQCYrA0Wd5-sjvx_iV0AT70jjJDcLPg72KmWfLEXGfCK0P1OU11xM8c';
        $client = new \Google_Client();
        $client->setApplicationName('Google Calendar API PHP Quickstart');
        $client->setScopes(\Google_Service_Calendar::CALENDAR);
        $client->setAuthConfig('../client4.json');
        $client->setAccessType('offline');
        // Load previously authorized credentials from a file.
        $credentialsPath = 'token4.json';
        if (file_exists($credentialsPath)) {
            $accessToken = json_decode(file_get_contents($credentialsPath), true);
        } else {
            // Request authorization from the user.
            $authUrl = $client->createAuthUrl();
            printf("Open the following link in your browser:\n%s\n", $authUrl);
            print 'Enter verification code: ';
            $authCode = '4/jwDheDJ3j2kSyYklHsDu08909xRXD_S3ZuDBox2bb6UxJ80Pc6_cgv4'; //trim(fgets(STDIN));
            // Exchange authorization code for an access token.
            $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
            // Check to see if there was an error.
            if (array_key_exists('error', $accessToken)) {
                throw new Exception(join(', ', $accessToken));
            }
            // Store the credentials to disk.
            if (!file_exists(dirname($credentialsPath))) {
                mkdir(dirname($credentialsPath), 0700, true);
            }
            file_put_contents($credentialsPath, json_encode($accessToken));
            printf("Credentials saved to %s\n", $credentialsPath);
        }
        $client->setAccessToken($accessToken);
        // Refresh the token if it's expired.
        if ($client->isAccessTokenExpired()) {
            $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            file_put_contents($credentialsPath, json_encode($client->getAccessToken()));
        }
        return $client;
    }
}