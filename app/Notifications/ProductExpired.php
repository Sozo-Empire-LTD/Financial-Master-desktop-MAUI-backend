<?php

namespace App\Notifications;

use App\Business;
use App\Product;
use App\Purchase;
use App\PurchaseProduct;
use App\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductExpired extends Notification
{
    use Queueable;

    public $product;
    public $business;
    public $user;
    public $purchase;
    public $purchaseProduct;

    /**
     * Create a new notification instance.
     *
     * @param Product $product
     * @param Business $business
     * @param User $user
     */
    public function __construct(Product $product, Business $business, User $user, Purchase $purchase, PurchaseProduct $purchaseProduct)
    {
        $this->product = $product;
        $this->business = $business;
        $this->user = $user;
        $this->purchase = $purchase;
        $this->purchaseProduct = $purchaseProduct;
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
        $url = env('APP_URL') . "/pos/purchase/{$this->purchase->slug}";
        if(Carbon::make($this->purchaseProduct->expires_on)->gt(Carbon::now())){
            return (new MailMessage)
                ->from('sozoempire@financialmaster.app', 'Financial Master')
                ->greeting('Hello!')
                ->line( "{$this->product->name} expiry date is ".
                    Carbon::createFromTimestamp(strtotime(Carbon::make($this->purchaseProduct->expires_on)))->diffForHumans().
                    " {$this->purchaseProduct->expires_on} belonging to {$this->business->name} POS.")
                ->action('Dashboard', $url)
                ->line('Thank you for using Financial Master!');
//                ->line('Regards,')
//                ->line('Sozo Empire Ltd. All Rights Reserved');
        }
        else{
            return (new MailMessage)
                ->from('sozoempire@financialmaster.app', 'Financial Master')
                ->greeting('Hello!')
                ->line( "{$this->product->name} expiry date was ".
                    Carbon::createFromTimestamp(strtotime(Carbon::make($this->purchaseProduct->expires_on)))->diffForHumans().
                    " {$this->purchaseProduct->expires_on} belonging to {$this->business->name} POS.")
                ->action('Dashboard', $url)
                ->line('Thank you for using Financial Master!');
//                ->line('Regards,')
//                ->line('Sozo Empire Ltd. All Rights Reserved');
        }

    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        if(Carbon::make($this->purchaseProduct->expires_on)->gt(Carbon::now())){
            return [
                'notification_type' => 'expired',
                'message_content' => "{$this->product->name} expiry date is ".
                    Carbon::createFromTimestamp(strtotime(Carbon::make($this->purchaseProduct->expires_on)))->diffForHumans().
                    " {$this->purchaseProduct->expires_on} belonging to {$this->business->name} POS",
                'link' => env('APP_URL') . "/pos/purchase/{$this->purchase->slug}"
            ];
        }
        else{
            return [
                'notification_type' => 'expired',
                'message_content' => "{$this->product->name} expiry date was ".
                    Carbon::createFromTimestamp(strtotime(Carbon::make($this->purchaseProduct->expires_on)))->diffForHumans().
                    " {$this->purchaseProduct->expires_on} belonging to {$this->business->name} POS",
                'link' => env('APP_URL') . "/pos/purchase/{$this->purchase->slug}"
            ];
        }

    }
}
