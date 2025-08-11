<?php

namespace App\Console\Commands;

use App\Mail\TestMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-daily-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Example email bhejna
        $data = [
            'email' => 'admindaireport@example.com',
            'name'  => 'Admin',
            'address' => 'Office',
        ];

        Mail::to($data['email'])->send(new TestMail($data));

        $this->info('Daily report sent successfully!');
    }
}
