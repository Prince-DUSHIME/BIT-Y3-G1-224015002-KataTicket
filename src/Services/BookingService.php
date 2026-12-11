<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Schedule;

// The booking rules: what can be booked, paid and cancelled
class BookingService
{
    // The departure, its taken seats and the date: or null when it cannot be booked any more
    public static function availability(int $scheduleId, string $date): ?array
    {
        Booking::expireStale();

        $trip = Schedule::find($scheduleId);
        if ($trip === null || !self::validDate($date, $trip['departure_time'])) {
            return null;
        }

        return [
            'trip'  => $trip,
            'date'  => $date,
            'taken' => Booking::takenSeats((int) $trip['route_id'], (int) $trip['bus_id'], $date, $trip['departure_time']),
        ];
    }

    // Create a pending booking. Returns ['id' => ...] or ['error' => language key].
    public static function create(int $userId, int $scheduleId, string $date, int $seat, string $name): array
    {
        $info = self::availability($scheduleId, $date);
        if ($info === null) {
            return ['error' => 'book.err.date'];
        }

        $trip = $info['trip'];
        if ($seat < 1 || $seat > (int) $trip['capacity']) {
            return ['error' => 'book.err.seat'];
        }
        if (in_array($seat, $info['taken'], true)) {
            return ['error' => 'book.err.taken'];
        }
        if (!preg_match("/^\\p{L}[\\p{L} .'\\-]{1,99}$/u", $name)) {
            return ['error' => 'book.err.name'];
        }

        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                $id = Booking::create([
                    'route_id'       => (int) $trip['route_id'],
                    'bus_id'         => (int) $trip['bus_id'],
                    'user_id'        => $userId,
                    'passenger_name' => $name,
                    'seat_no'        => $seat,
                    'travel_date'    => $date,
                    'departure_time' => $trip['departure_time'],
                    'amount'         => (int) $trip['fare'],   // the official fare, kept on the booking
                    'ticket_code'    => self::ticketCode(),
                ]);

                return ['id' => $id];
            } catch (\PDOException $error) {
                $message = $error->getMessage();
                if (str_contains($message, 'uq_bookings_ticket')) {
                    continue;                                   // same code by chance: try another
                }
                if (str_contains($message, 'uq_bookings_seat')) {
                    return ['error' => 'book.err.taken'];       // someone booked it a moment before
                }
                throw $error;
            }
        }

        throw new \RuntimeException('Could not create a ticket code');
    }

    // Simulated payment: no money moves, the booking just becomes "paid"
    public static function markPaid(int $bookingId, int $userId): bool
    {
        Booking::expireStale();

        return Booking::markPaid($bookingId, $userId);
    }

    // Free cancellation until cancel_hours_before hours before departure
    public static function canCancel(array $booking): bool
    {
        if (!in_array($booking['status'], ['pending', 'paid'], true)) {
            return false;
        }

        $departure = new \DateTime($booking['travel_date'] . ' ' . $booking['departure_time']);
        $deadline  = $departure->modify('-' . (int) config('cancel_hours_before', 2) . ' hours');

        return new \DateTime() < $deadline;
    }

    public static function cancel(int $bookingId, int $userId): bool
    {
        $booking = Booking::findForUser($bookingId, $userId);
        if ($booking === null || !self::canCancel($booking)) {
            return false;
        }

        return Booking::cancel($bookingId, $userId);
    }

    // The date must be real, not in the past, not too far ahead, and the bus must not have left yet
    private static function validDate(string $date, string $time): bool
    {
        $parsed = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            return false;
        }

        $today = date('Y-m-d');
        $last  = date('Y-m-d', strtotime('+' . (int) config('max_days_ahead', 90) . ' days'));
        if ($date < $today || $date > $last) {
            return false;
        }

        return !($date === $today && $time <= date('H:i:s'));
    }

    // A short readable code such as KT-7H3Q9A (no 0/O or 1/I to avoid mix-ups)
    private static function ticketCode(): string
    {
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $code     = 'KT-';

        for ($i = 0; $i < 6; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return $code;
    }
}
