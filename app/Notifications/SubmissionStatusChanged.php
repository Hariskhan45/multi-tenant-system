<?php

namespace App\Notifications;

use App\Models\Registration\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\OneSignal\OneSignalChannel;
use NotificationChannels\OneSignal\OneSignalMessage;

class SubmissionStatusChanged extends Notification
{
    use Queueable;


    protected $submission;
    /**
     * Create a new notification instance.
     */
    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [OneSignalChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toOneSignal($notifiable)
    {

        $englishTitle = trans('notifications.submission_status_update.title', [], 'en');
        $arabicTitle = trans('notifications.submission_status_update.title', [], 'ar');

        $englishBody = trans('notifications.submission_status_update.body', [
            'status' => $this->submission->status->getLabel('en')
        ], 'en');

        $arabicBody = trans('notifications.submission_status_update.body', [
            'status' => $this->submission->status->getLabel('ar')
        ], 'ar');

        $dataObj = [
            "id" => $this->submission->id,
            "status" => $this->submission->status->getString(),
        ];
        return OneSignalMessage::create()
            ->setParameter('contents', [
                'en' => $englishBody,
                'ar' => $arabicBody
            ])
            ->setParameter('headings', [
                'en' => $englishTitle,
                'ar' => $arabicTitle
            ])
            ->setParameter("priority", 10)
            ->setData("type", "submission_status_change")
            ->setData("data", json_encode($dataObj));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
