<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class SuspendUnverifiedUser implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        $users=\DB::table('users')->where('status','!=','active')->get();
        foreach($users as $user)
        {
            $specificDate = $user->created_at;
            $today = Carbon::today();
            $diff = $today->diffInDays($specificDate);
            if($diff>=3)
            {
                $user = \DB::table('users')->where('id', $user->id)->first();
                $user->status = "suspended";
                \DB::table('users')->where('id', $user->id)->update(['status' => $user->status]);
                
            }
        }
       
    }
}
