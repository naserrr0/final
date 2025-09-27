<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailNotification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Request;

class CustomVerifyEmail extends VerifyEmailNotification
{
    /**
     * تحديد رابط التحقق بناءً على نوع الطلب (ويب أو API)
     */
    protected function verificationUrl($notifiable)
    {
        $routeName = Request::wantsJson()
            ? 'api.verification.verify'   // ← للطلبات API
            : 'verification.verify';      // ← للطلبات الويب

        return URL::temporarySignedRoute(
            $routeName,
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }

    /**
     * بناء رسالة البريد الإلكتروني
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('تأكيد البريد الإلكتروني - ' . config('app.name'))
            ->greeting('أهلاً ' . $notifiable->name)
            ->line('شكراً لك على التسجيل في موقعنا!')
            ->line('يرجى النقر على الزر أدناه لتأكيد عنوان بريدك الإلكتروني:')
            ->action('تأكيد البريد الإلكتروني', $verificationUrl)
            ->line('إذا لم تقم بإنشاء حساب، فلا حاجة لأي إجراء.')
            ->line('هذا الرابط صالح لمدة ' . config('auth.verification.expire', 60) . ' دقيقة.')
            ->salutation('مع تحيات فريق ' . config('app.name'));
    }
}