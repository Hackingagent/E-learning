<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Course;
use App\Models\Instructor;

class NewCourseAddedNotification extends Notification
{
    use Queueable;

    public $course;
    public $instructor;

    /**
     * Create a new notification instance.
     */
    public function __construct(Course $course, Instructor $instructor)
    {
        $this->course = $course;
        $this->instructor = $instructor;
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
            ->subject("New Course Submitted for Approval")
            ->greeting("Hello Admin!")
            ->line("Instructor {$this->instructor->first_name} has added a new course")
            ->line("Course Title: {$this->course->title}")
            ->action('Review Course', url('/admin/courses'))
            ->line('Please review and approve if appropriate!');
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
