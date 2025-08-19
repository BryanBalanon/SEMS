<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\User;
use App\Mail\ReservationCreatedMail;
use App\Mail\ReservationStatusUpdatedMail;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public static function createReservationCreatedNotification(Reservation $reservation)
    {
        // Send email notification
        $emailToSend = null;
        $userName = null;

        if ($reservation->user && $reservation->user->email) {
            // Authenticated user with email
            $emailToSend = $reservation->user->email;
            $userName = $reservation->user->name;
        } elseif ($reservation->email) {
            // Guest user with email
            $emailToSend = $reservation->email;
            $userName = $reservation->name;
        }

        if ($emailToSend) {
            self::sendReservationCreatedEmail($reservation, $emailToSend, $userName);
        }
    }

    public static function createReservationStatusNotification(Reservation $reservation, string $status, ?string $remarks = null)
    {
        $statusMessages = [
            'approved' => 'Your reservation has been approved!',
            'denied' => 'Your reservation has been denied.',
            'picked_up' => 'Your equipment has been picked up.',
            'returned' => 'Your equipment has been returned.',
            'completed' => 'Your reservation has been completed.'
        ];

        $message = $statusMessages[$status] ?? "Your reservation status has been updated to: {$status}";
        
        if ($remarks) {
            $message .= "\n\nRemarks: {$remarks}";
        }

        // Send email notification to both authenticated users and guest users
        $emailToSend = null;
        $userName = null;

        if ($reservation->user && $reservation->user->email) {
            // Authenticated user with email
            $emailToSend = $reservation->user->email;
            $userName = $reservation->user->name;
        } elseif ($reservation->email) {
            // Guest user with email
            $emailToSend = $reservation->email;
            $userName = $reservation->name;
        }

        if ($emailToSend) {
            self::sendReservationStatusEmail($reservation, $status, $remarks, $emailToSend, $userName);
        }
    }

    private static function sendReservationCreatedEmail(Reservation $reservation, string $email, ?string $userName = null)
    {
        $recipientName = $userName ?? ($reservation->user ? $reservation->user->name : $reservation->name);

        try {
            // Send email using the new Mailable class
            Mail::to($email)->send(new ReservationCreatedMail($reservation, $recipientName));

            // Log successful email sending
            \Log::info("Reservation created email sent successfully to {$email} for reservation {$reservation->reservation_code}");
        } catch (\Exception $e) {
            // Log email sending errors but don't break the application
            \Log::error('Failed to send reservation created email: ' . $e->getMessage(), [
                'reservation_id' => $reservation->id,
                'email' => $email
            ]);
        }
    }

    private static function sendReservationStatusEmail(Reservation $reservation, string $status, ?string $remarks = null, string $email = null, ?string $userName = null)
    {
        // Use provided email or fall back to user's email
        $emailToSend = $email ?? ($reservation->user ? $reservation->user->email : $reservation->email);
        $recipientName = $userName ?? ($reservation->user ? $reservation->user->name : $reservation->name);

        if (!$emailToSend) {
            return;
        }

        try {
            // Send email using the new Mailable class
            Mail::to($emailToSend)->send(new ReservationStatusUpdatedMail($reservation, $status, $remarks, $recipientName));

            // Log successful email sending
            \Log::info("Reservation status email sent successfully to {$emailToSend} for reservation {$reservation->reservation_code}");
        } catch (\Exception $e) {
            // Log email sending errors but don't break the application
            \Log::error('Failed to send reservation status email: ' . $e->getMessage(), [
                'reservation_id' => $reservation->id,
                'email' => $emailToSend,
                'status' => $status
            ]);
        }
    }
}
