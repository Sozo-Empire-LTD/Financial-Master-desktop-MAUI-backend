<?php

namespace App\Notifications;

use App\Business;
use App\Product;
use App\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductFinished extends Notification
{
    use Queueable;

    public $product;
    public $business;
    public $user;
    public $quantity;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Product $product, Business $business, User $user, $quantity)
    {
        $this->product = $product;
        $this->business = $business;
        $this->user = $user;
        $this->quantity = $quantity;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $url = env('APP_URL');
        return (new MailMessage)
            ->from('sozoempire@financialmaster.app', 'Financial Master')
            ->greeting('Hello!')
            ->line("{$this->product->name} from {$this->business->name} is left with {$this->quantity} Please Re-Purchase.")
            ->action('Dashboard', $url)
            ->line('Thank you for using Financial Master!');
//            ->line('Regards,')
//            ->line('Sozo Empire Ltd. All Rights Reserved');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'notification_type' => 'finish',
            'message_content' => "{$this->product->name} from {$this->business->name} is left with {$this->quantity} Please Re-Purchase",
            'link' => env('APP_URL') . "/pos/products/{$this->product->slug}"

        ];
    }
}
