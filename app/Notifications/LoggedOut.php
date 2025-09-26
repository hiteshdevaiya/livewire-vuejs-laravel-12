<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Fcm\FcmChannel;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;

class LoggedOut extends BaseFcmNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected $deviceToken, protected $action)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable): CloudMessage
    {
        $locale = $notifiable->locale ?? config('app.locale');
        $notificationData = $this->prepareNotificationData($locale, true);

        return CloudMessage::new()->toToken($this->deviceToken)
            ->withNotification(FcmNotification::create($notificationData['title'], $notificationData['message']))
            ->withData(['type' => $notificationData['type']])
            ->withApnsConfig($this->getApnsConfig($notificationData))
            ->withAndroidConfig($this->getAndroidConfig());
    }

    private function prepareNotificationData($locale, $replaceVariables)
    {
        if ($this->action === "new_device") {
            $action = "logout";
            $title = "messages.push_notification.same_login.title";
            $message = "messages.push_notification.same_login.message";
        } elseif ($this->action === "inactive") {
            $action = "account_inactive";
            $title = "messages.push_notification.same_login.inactive_title";
            $message = "messages.push_notification.same_login.inactive_message";
        } elseif ($this->action === "delete") {
            $action = "account_delete";
            $title = "messages.push_notification.same_login.delete_title";
            $message = "messages.push_notification.same_login.delete_message";
        }

        $notification = [
            'type' => $action,
            'title' => $title,
            'message' => $message,
        ];

        if ($replaceVariables) {
            $notification['title'] = __($notification['title'], [], $locale);
            $notification['message'] = __($notification['message'], [], $locale);
        }

        return $notification;
    }
}
