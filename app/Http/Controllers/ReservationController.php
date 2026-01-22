<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Place;
use App\Models\Reservation;
use App\Models\ReservationDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use App\Mail\ConfirmationReservation;
use Illuminate\Support\Facades\Mail;

use Twilio\Rest\Client;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log; // asegúrate de importar esto


class ReservationController extends Controller
{
    public function index() {

        $reservations = Reservation::with(['user','place'])->get();
        return view('reservations.index', compact('reservations'));
    }

    public function indexConsultant() {

        $reservations = Reservation::with(['user','place'])->get();
        return view('consultant.index', compact('reservations'));
    }

    public function indexClient() {

        $clientId = Auth::user()->id;

        $reservations = Reservation::with('place')->where('user_id', $clientId)->get();
        return view('client.index', compact('reservations'));
    }

    public function create() {
        $places = Place::all();
        $users = User::where('rol_id',3)->whereNull('deleted_at')->get();
        return view('reservations.create', compact('users','places'));
    }

    public function store(Request $request) {

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'place_id' => 'required|integer|in:1,2',
            'reservation_date' => 'required|date',
            'start_time' => 'required|date_format:H:i|after_or_equal:08:00|before_or_equal:17:00',
            'end_time' => 'required|date_format:H:i|before_or_equal:18:00',
            'reservation_status' => 'required|in:pendiente,confirmada,cancelada',
            'payment_status' => 'required|in:pendiente,pagado,fallido',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $reservation = Reservation::create([
            'user_id' => $request->user_id,
            'place_id' => $request->place_id,
            'reservation_date' => $request->reservation_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'reservation_status' => $request->reservation_status,
            'payment_status' => $request->payment_status,
            'total_amount' => $request->total_amount,
        ]);

        $user = User::find($request->user_id);
        $place = Place::find($request->place_id);

        $data = [
            'name' => $user->name,
            'lastname' => $user->lastname,
            'placeName' => $place->name,
            'mail' => $user->email,
            'reservationDate' => $reservation->reservation_date,
            'startTime' => $reservation->start_time,
            'endTime' => $reservation->end_time,
            'total' => $reservation->total_amount,
        ];

        Mail::to($user->email)->send(new ConfirmationReservation($data));

        $userPhone = $user->telephone;
        if($userPhone){
            $this->sendWhastsAppMessage($userPhone, $this->createWhatsAppMessage($reservation,$data['name'],$data['lastname']));
        }

        return redirect()->route('reservations.index')->with('success','Reserva creada correctamente');
    }

    public function edit(string $id) {

        $reservation = Reservation::findOrFail($id);
        $reservation->start_time = Carbon::parse($reservation->start_time)->format('H:i');
        $reservation->end_time = Carbon::parse($reservation->end_time)->format('H:i');

        $users = User::where('rol_id',3)->whereNull('deleted_at')->get();
        $places = Place::all();
        return view('reservations.edit', compact('reservation', 'users', 'places'));
    }

    public function update(Request $request, $id) {

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'place_id' => 'required|integer|in:1,2',
            'reservation_date' => 'required|date',
            'start_time' => 'required|date_format:H:i|after_or_equal:08:00|before_or_equal:17:00',
            'end_time' => 'required|date_format:H:i|before_or_equal:18:00',
            'reservation_status' => 'required|in:pendiente,confirmada,cancelada',
            'payment_status' => 'required|in:pendiente,pagado,fallido',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $reservation = Reservation::findOrFail($id);

        $reservation->update($request->all());

        return redirect()->route('reservations.index')->with('success','Reserva modificada correctamente');
    }

    public function cancel(Request $request) {

        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'cancellation_reason' => 'required|string',
        ]);

        $reservation = Reservation::findOrFail($request->reservation_id);
        $reservation->reservation_status = 'cancelada';
        $reservation->cancellation_reason = $request->cancellation_reason;
        $reservation->save();

        return response()->json([
            'success' => true,
            'message' => 'La reserva ha sido cancelada exitosamente',
        ]);
    }

    public function reservationsCalendar() {
        $places = Place::all();
        return view('reservations.calendar', compact('places'));
    }

    public function clientCalendar() {
        $places = Place::all();
        return view('client.calendar', compact('places'));
    }

    public function getAllReservations(Request $request) {

        $query = Reservation::query();

        // Si hay un place_id y no es "all", aplicar filtro
        if ($request->has('place_id') && $request->place_id !== 'all') {
            $query->where('place_id', $request->place_id);
        }

        $reservations = $query->with(['user', 'place'])->get();

        $events = [];

        foreach ($reservations as $reservation) {
            $color = '#0AB39C';
            $bordercolor = '#0AB39C';

            if($reservation->reservation_status === 'pendiente') {
                $color = '#F7B84B';
                $bordercolor = '#F7B84B';
            } elseif($reservation->reservation_status === 'cancelada') {
                $color = '#F06548';
                $bordercolor = '#F06548';
            }
            $events[] = [
                'title' => 'Reserva de ' . $reservation->user->name . ' ' . $reservation->user->lastname . ' de ' . $reservation->place->name,
                'start' => $reservation->reservation_date . 'T' . $reservation->start_time,
                'end' => $reservation->reservation_date . 'T' . $reservation->end_time,
                'backgroundColor' => $color,
                'borderColor' => $bordercolor,
            ];
        }

        return response()->json($events);
    }

    public function getAllReservationsLanding(Request $request) {

        $query = Reservation::query();

        // Si hay un place_id y no es "all", aplicar filtro
        if ($request->has('place_id') && $request->place_id !== 'all') {
            $query->where('place_id', $request->place_id);
        }

        $reservations = $query->with(['user', 'place'])->get();

        $events = [];

        foreach ($reservations as $reservation) {
            $color = '#0AB39C';
            $bordercolor = '#0AB39C';

            if($reservation->reservation_status === 'pendiente') {
                $color = '#F7B84B';
                $bordercolor = '#F7B84B';
            } elseif($reservation->reservation_status === 'cancelada') {
                $color = '#F06548';
                $bordercolor = '#F06548';
            }
            $events[] = [
                'title' => 'Reserva de ' . $reservation->place->name,
                'start' => $reservation->reservation_date . 'T' . $reservation->start_time,
                'end' => $reservation->reservation_date . 'T' . $reservation->end_time,
                'backgroundColor' => $color,
                'borderColor' => $bordercolor,
            ];
        }

        return response()->json($events);
    }

    public function getReservationsByClient(Request $request) {

        $clientId = Auth::user()->id;

        $query = Reservation::query();

        // Si hay un place_id y no es "all", aplicar filtro
        if ($request->has('place_id') && $request->place_id !== 'all') {
            $query->where('place_id', $request->place_id);
        }

        $reservations = $query->with('place')->where('user_id', $clientId)->get();

        $events = [];

        foreach ($reservations as $reservation) {
            $color = '#0AB39C';
            $bordercolor = '#0AB39C';

            if($reservation->reservation_status === 'pendiente') {
                $color = '#F7B84B';
                $bordercolor = '#F7B84B';
            } elseif($reservation->reservation_status === 'cancelada') {
                $color = '#F06548';
                $bordercolor = '#F06548';
            }
            $events[] = [
                'title' => 'Reserva de ' . $reservation->place->name,
                'start' => $reservation->reservation_date . 'T' . $reservation->start_time,
                'end' => $reservation->reservation_date . 'T' . $reservation->end_time,
                'backgroundColor' => $color,
                'borderColor' => $bordercolor,
            ];
        }

        return response()->json($events);
    }

    public function clientReservation() {
        $places = Place::all();
        return view('client.create', compact('places'));
    }

    public function completePayment(Request $request) {
        $request->validate([
            'orderID' => 'required',
            'details' => 'required',
            'user_id' => 'required|exists:users,id',
            'place_id' => 'required|exists:places,id',
            'reservation_date' => 'required|date',
            'start_time' => 'required|date_format:H:i|after_or_equal:08:00|before_or_equal:17:00',
            'end_time' => 'required|date_format:H:i|before_or_equal:18:00',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $details = $request->details;
        $payment_status = $details['status'];
        if($payment_status === 'COMPLETED') {
            $reservation = Reservation::create([
                'user_id' => $request->user_id,
                'place_id' => $request->place_id,
                'reservation_date' => $request->reservation_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'reservation_status' => 'confirmada',
                'payment_status' => 'pagado',
                'total_amount' => $request->total_amount,
            ]);

            $transaction_id = $details['id'] ?? null;
            $payer_id = $details['payer']['payer_id'] ?? null;
            $payer_email = $details['payer']['email_address'] ?? null;
            $amount = $details['purchase_units'][0]['amount']['value'] ?? null;

            ReservationDetail::create([
                'reservation_id' => $reservation->id,
                'transaction_id' => $transaction_id,
                'payer_id' => $payer_id,
                'payer_email' => $payer_email,
                'payment_status' => $payment_status,
                'amount' => $amount,
                'response_json' => json_encode($details),
            ]);

            $user = User::find($request->user_id);
            $place = Place::find($request->place_id);

            $data = [
                'name' => $user->name,
                'lastname' => $user->lastname,
                'placeName' => $place->name,
                'mail' => $user->email,
                'reservationDate' => $reservation->reservation_date,
                'startTime' => $reservation->start_time,
                'endTime' => $reservation->end_time,
                'total' => $reservation->total_amount,
            ];

            Mail::to($user->email)->send(new ConfirmationReservation($data));

            $userPhone = $user->telephone;
            if($userPhone){
                $this->sendWhastsAppMessage($userPhone, $this->createWhatsAppMessage($reservation,$data['name'],$data['lastname'],$data['placeName']));
            }

            return response()->json(['success' => true]);

        } else {
            return response()->json(['error' => 'Pago no completado'], 400);
        }
    }

    // Método para generar el mensaje de confirmación de WhatsApp
    protected function createWhatsAppMessage($reservation, $userName, $userLastname, $placeName){
        return "Hola {$userName} {$userLastname}, tu reserva ha sido confirmada.\n".
            "Lugar: {$placeName}\n".
            "Fecha: {$reservation->reservation_date}\n".
            "Hora de Inicio: {$reservation->start_time}\n".
            "Hora de Fin: {$reservation->end_time}\n".
            "Costo Total: {$reservation->total_amount}\n".
            "Gracias por elegir nuestros servicios.\n".
            "¡Te esperamos!.\n";
    }

    // Método para enviar un mensaje de WhatsApp
    protected function sendWhastsAppMessage($to,$message){
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $twilio = new Client($sid,$token);

        $twilio->messages->create(
            "whatsapp:+{$to}",
            [
                'from' => env('TWILIO_WHATSAPP_FROM'),
                'body' => $message
            ]
        );
    }

    // Método para mostrar todos los pagos
    public function showPayments() {
        $payments = ReservationDetail::with(['reservation.user','reservation.place'])->get();
        return view('reservations.payments', compact('payments'));
    }

    public function showPaymentsByClient() {
        $clientId = Auth::user()->id;

        $payments = ReservationDetail::whereHas('reservation', function($query) use ($clientId){
            $query->where('user_id', $clientId);
        })->get();
        return view('client.payments', compact('payments'));
    }
}
