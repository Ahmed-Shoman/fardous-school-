<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\VonageMessage; // لو بتستخدم Vonage
// use Illuminate\Notifications\Messages\NexmoMessage; // قديم
// لو بتستخدم Twilio عبر custom channel, عدل هنا.

class OtpSmsNotification extends Notification
{
    use Queueable;

    protected $otp;
    protected $minutes;

    public function __construct(string $otp, int $minutes = 5)
    {
        $this->otp = $otp;
        $this->minutes = $minutes;
    }

    public function via($notifiable)
    {
        // نفترض استخدام Vonage (Nexmo). لو عندك قناة SMS أخرى، غيّر.
        // للتجربة: استخدم 'database' أو 'mail' بدلاً من 'vonage'
        return config('services.vonage.key') ? ['vonage'] : ['database'];
    }

    public function toVonage($notifiable)
    {
        $message = "رمز التحقق الخاص بك: {$this->otp}. صالح لـ {$this->minutes} دقائق.";
        
        return (new VonageMessage())
            ->content($message)
            ->from(config('services.vonage.sms_from', 'School'));
    }

    // اختياري: لو حبيت تدعم database أو mail
    public function toArray($notifiable)
    {
        return [
            'message' => "تم إرسال OTP.",
        ];
    }
}
