<?php

namespace App\Http\Modules\Plugins;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use App\Reservation;

class OmnisendHelper
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.omnisend.api_key');
        $this->baseUrl = config('services.omnisend.base', 'https://api.omnisend.com/v3');
    }

    /**
     * Create or update contact in Omnisend and return contactID
     *
     * @param \App\Reservation $reservation
     * @return string|null
     */
    public function createOrUpdateContact(Reservation $reservation)
    {
        if (empty($reservation->email)) {
            Log::warning('Omnisend: reservation has no email, id=' . $reservation->id);
            return null;
        }

        $client = new Client([
            'base_uri' => $this->baseUrl,
            'headers'  => [
                'X-API-KEY'    => $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'http_errors' => false,
            'timeout' => 10,
        ]);

        $payload = [
            'email'     => $reservation->email,
            'firstName' => $reservation->name ?? '',
            'phone'     => $reservation->phone ?? '',
            'status'    => 'subscribed'
        ];

        try {
            $res = $client->post('/contacts', ['json' => $payload]);
            $body = json_decode((string)$res->getBody(), true);

            if (isset($body['contactID'])) {
                return $body['contactID'];
            }

            // Some responses return contact or errors — log for debugging
            Log::warning('Omnisend contact create/update response', [
                'status' => $res->getStatusCode(),
                'body'   => $body
            ]);

            // Sometimes API returns "existing contact" with id under different key; try common keys:
            if (isset($body['contact']['contactID'])) {
                return $body['contact']['contactID'];
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Omnisend createOrUpdateContact error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send a custom BirthdayReservation event to Omnisend for a single reservation
     *
     * @param \App\Reservation $reservation
     * @return bool
     */
    public function sendBirthdayEvent(Reservation $reservation)
    {
        if (!$reservation || empty($reservation->email)) {
            Log::warning('Omnisend: invalid reservation for event');
            return false;
        }

        $contactId = $this->createOrUpdateContact($reservation);
        if (!$contactId) {
            Log::error('Omnisend: unable to get contactID for reservation id=' . $reservation->id);
            return false;
        }

        $client = new Client([
            'base_uri' => $this->baseUrl,
            'headers'  => [
                'X-API-KEY'    => $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'http_errors' => false,
            'timeout' => 10,
        ]);

        $payload = [
            // Using Omnisend v3 events structure — attach by contactID so event links to contact
            'contactID' => $contactId,
            'eventName' => 'BirthdayReservation',
            'properties' => [
                'reservation_id'  => $reservation->id,
                'name'            => $reservation->name ?? '',
                'email'           => $reservation->email,
                'phone'           => $reservation->phone ?? '',
                'players'         => $reservation->players ?? '',
                'event_type'      => $reservation->celebration_type ?? '',
                'date'            => $reservation->data ?? '',
                'time_from'       => $reservation->time_from ?? '',
                'time_to'         => $reservation->time_to ?? '',
                'total'           => $reservation->total ?? '',
                'comment'         => $reservation->comment ?? '',
                'created_at'      => (string)$reservation->created_at ?? '',
            ],
        ];

        try {
            $res = $client->post('/events', ['json' => $payload]);
            $status = $res->getStatusCode();
            $body = json_decode((string)$res->getBody(), true);

            if ($status >= 200 && $status < 300) {
                Log::info("Omnisend event sent for reservation {$reservation->id}");
                return true;
            }

            Log::error('Omnisend event failed', ['status' => $status, 'body' => $body, 'payload' => $payload]);
            return false;
        } catch (\Exception $e) {
            Log::error('Omnisend sendBirthdayEvent exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send events for past reservations
     */
    public function sendBirthdayEventForPastReservations()
    {
        $query = Reservation::where('celebration_type', 'Gimtadienis')
            ->where('status', Reservation::STATUS_PAID);

        $total = $query->count();
        Log::info("Omnisend: found {$total} past birthday reservations");
        $query->chunk(50, function ($reservations) {
            foreach ($reservations as $reservation) {
                $this->sendBirthdayEvent($reservation);
                // small delay to reduce risk of throttling
                usleep(300000); // 0.3s
            }
            sleep(1);
        });
    }
}
