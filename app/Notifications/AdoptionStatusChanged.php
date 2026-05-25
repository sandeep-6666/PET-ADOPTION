<?php

namespace App\Notifications;

use App\Models\AdoptionApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;

class AdoptionStatusChanged extends Notification
{
    use Queueable;

    protected $application;

    /**
     * Create a new notification instance.
     */
    public function __construct(AdoptionApplication $application)
    {
        $this->application = $application;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the status change message.
     */
    protected function getStatusMessage(): string
    {
        return match($this->application->status) {
            'approved', 'accepted' => 'Your adoption request for ' . $this->application->pet->name . ' was accepted.',
            'rejected' => 'Your adoption request for ' . $this->application->pet->name . ' was rejected.',
            'processing' => 'Your application is being processed.',
            default => 'Your adoption request for ' . $this->application->pet->name . ' is pending.',
        };
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Adoption Application Status Updated')
            ->line($this->getStatusMessage())
            ->action('View Application', url(route('adoptions.show', $this->application)))
            ->line('Thank you for using our platform!');
    }

    /**
     * Store notification in the database.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'pet_name' => $this->application->pet->name,
            'status' => $this->application->status,
            'message' => $this->getStatusMessage(),
        ];
    }
}
?>
