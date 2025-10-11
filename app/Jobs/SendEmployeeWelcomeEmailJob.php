<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\EmployeeWelcomeEmail;
use Illuminate\Support\Facades\Mail;
class SendEmployeeWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $emailValue;
    public function __construct($emailValue = [])
    {
        $this->emailValue = $emailValue;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->emailValue['email'])->queue(new EmployeeWelcomeEmail($this->emailValue));
    }
}
