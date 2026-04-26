<?php

declare(strict_types=1);

namespace App\Listeners\Consultations;

use App\Events\Consultations\ConsultationCompleted;
use App\Notifications\Consultations\ConsultationScheduledNotification;
use App\Notifications\Consultations\ConsultationReminderNotification;
use App\Notifications\Consultations\ConsultationApprovedNotification;
use App\Notifications\Consultations\ConsultationScheduledNotification as ScheduledNotification;
use App\Notifications\Consultations\ConsultationApprovedNotification as ApprovedNotification;
use App\Notifications\Consultations\ConsultationReminderNotification as ReminderNotification;

class SendConsultationCompletedNotification
{
    public function handle(ConsultationCompleted $event): void
    {
        // Notify student that consultation has been completed
        $event->consultation->student->notify(
            new \App\Notifications\Consultations\ConsultationApprovedNotification($event->consultation)
        );
    }
}
