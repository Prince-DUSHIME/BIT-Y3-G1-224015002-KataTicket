<?php

namespace App\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;

// Choose a seat, pay, see your bookings and tickets
class BookingController
{
    // The seat map for one departure on one date
    public function seats(): void
    {
        Auth::requireLogin();

        $info = BookingService::availability((int) get_string('schedule', 10), get_string('date', 10));
        if ($info === null) {
            Flash::add('warning', t('book.err.date'));
            redirect(route_url('home'));
        }

        render('booking/seats', [
            'pageTitle' => t('book.title'),
            'trip'      => $info['trip'],
            'taken'     => $info['taken'],
            'date'      => $info['date'],
            'scripts'   => ['seatmap.js'],
        ]);
    }

    // Create the pending booking, then go to payment
    public function store(): void
    {
        Auth::requireLogin();
        $this->onlyPost();
        Csrf::check();

        $scheduleId = (int) post_string('schedule', 10);
        $date       = post_string('date', 10);
        $result     = BookingService::create(
            (int) Auth::id(),
            $scheduleId,
            $date,
            (int) post_string('seat', 4),
            post_string('passenger', 100)
        );

        if (isset($result['error'])) {
            Flash::add('warning', t($result['error']));
            redirect($result['error'] === 'book.err.date'
                ? route_url('home')
                : route_url('book', ['schedule' => $scheduleId, 'date' => $date]));
        }

        redirect(route_url('pay', ['id' => $result['id']]));
    }

    // Simulated payment page (GET shows it, POST pays)
    public function pay(): void
    {
        Auth::requireLogin();
        Booking::expireStale();

        $id      = (int) get_string('id', 10);
        $booking = Booking::findForUser($id, (int) Auth::id());
        if ($booking === null) {
            (new PageController())->notFound();
            return;
        }
        if ($booking['status'] === 'paid') {
            redirect(route_url('ticket', ['id' => $id]));
        }
        if ($booking['status'] === 'cancelled') {
            Flash::add('warning', t('pay.expired'));
            redirect(route_url('my-bookings'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::check();

            if (!in_array(post_string('method', 10), ['mtn', 'airtel', 'card'], true)) {
                Flash::add('warning', t('pay.err.method'));
                redirect(route_url('pay', ['id' => $id]));
            }

            if (BookingService::markPaid($id, (int) Auth::id())) {
                Flash::add('success', t('pay.done'));
                redirect(route_url('ticket', ['id' => $id]));
            }

            Flash::add('warning', t('pay.expired'));
            redirect(route_url('my-bookings'));
        }

        render('booking/pay', [
            'pageTitle' => t('pay.title'),
            'booking'   => $booking,
            'minutes'   => max(1, (int) config('pending_minutes', 15) - (int) $booking['age_minutes']),
        ]);
    }

    // The printable e-ticket (only for paid bookings of the logged-in user)
    public function ticket(): void
    {
        Auth::requireLogin();

        $id      = (int) get_string('id', 10);
        $booking = Booking::findForUser($id, (int) Auth::id());
        if ($booking === null) {
            (new PageController())->notFound();
            return;
        }
        if ($booking['status'] === 'pending') {
            redirect(route_url('pay', ['id' => $id]));
        }
        if ($booking['status'] === 'cancelled') {
            redirect(route_url('my-bookings'));
        }

        render('booking/ticket', ['pageTitle' => t('ticket.title'), 'booking' => $booking]);
    }

    // All bookings of the logged-in user
    public function mine(): void
    {
        Auth::requireLogin();
        Booking::expireStale();

        $bookings = Booking::forUser((int) Auth::id());

        foreach ($bookings as &$booking) {
            $booking['can_cancel'] = BookingService::canCancel($booking);

            $departure = new \DateTime(
                $booking['travel_date'] . ' ' . $booking['time']
            );

            $booking['is_departed'] = $departure <= new \DateTime();
        }

        unset($booking);

        render('booking/mine', [
            'pageTitle' => t('mine.title'),
            'bookings'  => $bookings,
        ]);
    }


    public function cancel(): void
    {
        Auth::requireLogin();
        $this->onlyPost();
        Csrf::check();
        Booking::expireStale();

        $bookingId = (int) post_string('id', 10);
        $userId = (int) Auth::id();
        $booking = Booking::findForUser($bookingId, $userId);

        // Booking not found or not owned by user
        if ($booking === null) {
            Flash::add('warning', t('mine.cancel.unavailable'));
            redirect(route_url('my-bookings'));
        }

        // Already cancelled
        if ($booking['status'] === 'cancelled') {
            Flash::add('warning', t('mine.cancel.already'));
            redirect(route_url('my-bookings'));
        }

        $departure = new \DateTime($booking['travel_date'] . ' ' . $booking['departure_time']);
        $now = new \DateTime();

        // Departure already passed
        if ($departure <= $now) {
            Flash::add('warning', t('mine.cancel.departed'));
            redirect(route_url('my-bookings'));
        }

        // Cancellation restriction period
        if (!BookingService::canCancel($booking)) {
            $minutesLeft = (int) ceil(($departure->getTimestamp() - $now->getTimestamp()) / 60);
            $timeLeft = '';
            if ($minutesLeft >= 60) {
                $hours = intdiv($minutesLeft, 60);
                $minutes = $minutesLeft % 60;
                $timeLeft = $hours . ' ' . t('mine.time.hours');
                if ($minutes > 0) {
                    $timeLeft .= ' ' . $minutes . ' ' . t('mine.time.minutes');
                }
            } else {
                $timeLeft = $minutesLeft . ' ' . t('mine.time.minutes');
            }
            Flash::add('warning', sprintf(t('mine.cancel.restricted'), $timeLeft));
            redirect(route_url('my-bookings'));
        }

        // Proceed with cancellation
        $success = BookingService::cancel($bookingId, $userId);
        Flash::add($success ? 'success' : 'warning', $success ? t('mine.cancelled') : t('mine.cancel.unavailable'));
        redirect(route_url('my-bookings'));
    }

    private function onlyPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(route_url('home'));
        }
    }
}
