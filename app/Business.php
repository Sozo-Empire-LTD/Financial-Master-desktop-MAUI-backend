<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Business extends Model
{
    public $table = 'business';

    use SoftDeletes;

    protected $fillable = [
        'business_type',
        'name',
        'short_name',
        'address',
        'phone',
        'max_product',
        'phone2',
        'website',
        'email',
        'tax_payers_no',
        'registration_number',
        'about',
        'logo',
        'image_logo',
        'slug',
        'logged_by',
        'business_currency',
        'previous_currency',
    ];

    protected $dates = [
        'created_at', // Add 'created_at' to the $dates array
        // Other date attributes...
    ];
    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Add the boot method to handle the created event
    public static function boot()
    {
        parent::boot();

        static::created(function ($business) {
            // Create a corresponding scheduled_reports record
            DB::table('scheduled_reports')->insert([
                'business_id' => $business->id,
                'valuation' => 'YES',
                'income' => 'YES',
                'expense' => 'YES',
                'sales' => 'YES',
                'transfers' => 'YES',
                'purchases' => 'YES',
                'general' => 'YES',
                'report_intervals' => 'monthly',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    public function isMine()
    {
        return $this->logged_by == Auth::user()->id;
    }

    public function isShop()
    {
        return $this->business_type == 2;
    }
    public function isServiceShop()
    {
        return $this->business_type == 3;
    }

    public static function getSelectedDay()
    {
        $business = self::where('id', get_b())->first();

        if ($business) {
            $numericDay = $business->startWeek;
            $daysOfWeek = ['MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY', 'SUNDAY'];

            return in_array($numericDay, range(1, 7)) ? $daysOfWeek[$numericDay - 1] : 'Monday'; // Ensure the value is within the valid range
        }

        // Default value if the business record is not found
        return 'MONDAY';
    }

    public static function selectedEndDay()
    {
        $selectedDay = static::getSelectedDay();

        // Convert the selected day to a Carbon instance
        $carbonSelectedDay = Carbon::createFromFormat('l', $selectedDay);

        // Calculate the end day by adding 7 days to the selected day
        $endDay = $carbonSelectedDay->copy()->addDays(6);

        // Return the day name of the end day
        return $endDay->format('l');
    }

    public static function getSelectedDayNumeric()
    {
        $selectedDay = static::getSelectedDay();

        // Convert the selected day to a Carbon instance
        $carbonSelectedDay = Carbon::createFromFormat('l', $selectedDay);

        // Return the numeric value of the selected day
        return (($carbonSelectedDay->dayOfWeek + 6) % 7) + 1;
    }

    public static function selectedEndDayNumeric()
    {
        $selectedDayNumeric = static::getSelectedDayNumeric();

        // Calculate the end day by adding 6 days to the selected day
        $endDayNumeric = ($selectedDayNumeric + 6) % 7; // Ensure it wraps around to the next week

        return (($endDayNumeric + 6) % 7) + 1; // Add 1 to match Carbon's numeric representation
    }

    public function budgetSections()
    {
        return $this->hasMany(BudgetSection::class, 'business_id');
    }
    public function budgeting()
    {
        return $this->hasMany(Budgeting::class, 'business_id');
    }

    public function i_budgetSections()
    {
        return $this->hasMany(BudgetSection::class, 'business_id')->where('type', 'income');
    }

    /**
     * Define the relationship to BudgetSection where type is 'expense'
     */
    public function x_budgetSections()
    {
        return $this->hasMany(BudgetSection::class, 'business_id')->where('type', 'expense');
    }

    public function isOrg()
    {
        return $this->business_type == 1;
    }

    public function roles()
    {
        return $this->hasMany(Roles::class, 'business_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function loggedBy()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function type()
    {
        return $this->belongsTo(BusinessType::class, 'business_type');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'business_users', 'business_id');
    }

    public function activeUser()
    {
        return $this->belongsToMany(User::class, 'business_users', 'business_id')->where('business_users.status', 'active');
    }

    //Cash Flow
    public function expenses()
    {
        return $this->hasMany(Expenses::class, 'business_id');
    }

    public function incomes()
    {
        return $this->hasMany(Income::class, 'business_id');
    }

    public function inventory_categories()
    {
        // Since there's no direct relationship, return null or an empty collection
        return null; // or collect();
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function debts()
    {
        return $this->hasMany(Debt::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function Liabilities()
    {
        return $this->hasMany(Liability::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'shop_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'business_id');
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'product');
    }

    public function allCategories()
    {
        return $this->hasMany(Category::class, 'business_id');
    }

    public function categoriesserv()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'service');
    }

    public function i_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'income');
    }
    public function i_parent_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'income')->where('parent', 1);
    }
    public function i_norm_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'income')->where('parent', 0);
    }

    public function x_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'expense');
    }
    public function x_parent_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'expense')->where('parent', 1);
    }
    public function x_norm_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'expense')->where('parent', 0);
    }
    public function s_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'service');
    }

    public function l_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'location');
    }
    // public function a_categories()
    // {
    //     return $this->hasMany(InventoryCategory::class, 'business_id')->where('type', 'asset');
    // }

    // public function l_categories()
    // {
    //     return $this->hasMany(InventoryCategory::class, 'business_id')->where('type', 'liability');
    // }

    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'business_id');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function sales()
    {
        return $this->hasMany(Sales::class, 'shop_id');
    }


    public function salesfetch($id, $from, $to, $business_ids)
    {
        return Sales::where('id', $id)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
            ->whereIn('business_id', $business_ids)
            ->where('status', '!=', 'Denied') // Ensure status check here
            ->first(['quantity', 'total', 'status']);
    }

    public function defects()
    {
        return $this->hasMany(Defects::class, 'shop_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'shop_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function suspend()
    {
        $this->status = 'suspended';
        $this->save();
    }

    public function activate()
    {
        $this->status = 'active';
        $this->save();
    }

    public function reports()
    {
        return $this->hasMany(ScheduledReport::class, 'business_id');
    }


}
