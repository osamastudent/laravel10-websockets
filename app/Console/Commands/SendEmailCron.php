<?php

namespace App\Console\Commands;

use App\Mail\TestMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Mail;

class SendEmailCron extends Command
{
    /**
     * Command ka naam jo artisan se run hoga
     */
    protected $signature = 'send:email-cron';

    /**
     * Command ka description
     */
    protected $description = 'Send daily email at 10 AM';

    /**
     * Command execute hone par yeh chalega
     */
  public function handle()
{
    $response = Http::get('https://jsonplaceholder.typicode.com/users');
    $users = $response->json();

    if (!empty($users)) {
        foreach ($users as $user) {
            if (!User::where('email', $user['email'])->exists()) {
                $data = User::create([
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'password' => bcrypt('123456789')
                ]);

                // Email send loop ke andar
                Mail::to($data->email)->send(new TestMail($data));
            }
        }
    }

    $this->info('Users fetched and emails sent successfully.');
}


// public function handle()
// {
//     $users = User::all();

//     foreach ($users as $data) {
//         Mail::to($data->email)->send(new TestMail($data));
//     }

//     $this->info('Emails sent to all users.');
// }


}
