<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Course;
use App\Models\Material;

class NewCourseMaterialNotification extends Notification
{
    use Queueable;

    public $course;
    public $material;

    /**
     * Create a new notification instance.
     */
    public function __construct(Course $course, Material $material)
    {
        $this->course = $course;
        $this->material = $material;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New Material has been uploaded in {$this->course->title}")
            ->greeting("Hello {$notifiable->name}")
            ->line("New Material has been added to your course: {$this->course->title}")
            ->line("Material Title: {$this->material->title}")
            ->action('View Material', url('/student/my-courses'))
            ->line('Thank you for using our application!');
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
