<?php

namespace App\Jobs;

use App\Mail\verificationEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendVerification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $unverifiedUsers = \DB::table('users')->where('status', '!=', 'active')->get();
        foreach ($unverifiedUsers as $user) {
            $tokenData = \DB::table('verify_user')->where('email', $user->email)->first();
            $link = route('user.verify.account', [$tokenData->token, urlencode($user->email)]);
            if ($tokenData) {
                $data['link'] = $link;
                $data['email'] = $user->email;
                try {
                    // Send the verification email
                    Mail::to($user->email)->send(new VerificationEmail($data));
                } catch (\Exception $e) {
                    // Log the error for debugging purposes
                    \Log::error('Verification email sending failed: ' . $e->getMessage());
                
                    // Return a user-friendly error message
                    return redirect()->back()->with('error', 'Verification email not sent. Check Internet connection.');
                }
                
            }
        }
    }
}
