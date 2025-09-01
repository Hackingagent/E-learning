<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Student;
use App\Models\Course;

class NewEnrollmentNotification extends Notification
{
    use Queueable;

    public $student;
    public $course;

    /**
     * Create a new notification instance.
     */
    public function __construct(Course $course, Student $student)
    {
        $this->course = $course;
        $this->student = $student;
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
            ->subject("New Enrollment in {$this->course->title}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->student->name} has enrolled in your course: {$this->course->title}")
            ->action('View Enrollment', url('/instructor/login'))
            ->line('Thank you for teaching with us');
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
