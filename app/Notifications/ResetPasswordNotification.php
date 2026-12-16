<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Email teks sederhana berbahasa Indonesia.
     */
    public function toMail($notifiable): MailMessage
    {
        $menit = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Atur Ulang Password SIMAK TQA')
            ->greeting('Assalamu\'alaikum,')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun SIMAK TQA Darussalam Anda.')
            ->action('Atur Ulang Password', $this->resetUrl($notifiable))
            ->line('Tautan ini berlaku selama '.$menit.' menit dan hanya dapat digunakan satu kali.')
            ->line('Jika Anda tidak meminta pengaturan ulang password, abaikan email ini.');
    }
}
