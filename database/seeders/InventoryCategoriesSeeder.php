<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Taxes', 'slug' => 'tax', 'description' => 'Taxes', 'type' => 'liability'],
            ['name' => 'Wages', 'slug' => 'wages', 'description' => 'Wages', 'type' => 'liability'],
            ['name' => 'Long term Debts', 'slug' => 'l_debts', 'description' => 'Long term Debts', 'type' => 'liability'],
            ['name' => 'Short term Debts', 'slug' => 's_debts', 'description' => 'Short term Debts', 'type' => 'liability'],
            ['name' => 'Other Liabilities', 'slug' => 'other_liabilities', 'description' => 'Others Liabilities', 'type' => 'liability'],

            ['name' => 'Prepaid Expenses', 'slug' => 'prepaid', 'description' => 'Prepaid Expenses', 'type' => 'asset'],
            ['name' => 'Property, Plant, Equipment', 'slug' => 'pp$e', 'description' => 'Property, Plant, Equipment', 'type' => 'asset'],
            ['name' => 'Long term Investment', 'slug' => 'l_investment', 'description' => 'Long term Investment', 'type' => 'asset'],
            ['name' => 'Short term Investment', 'slug' => 's_investment', 'description' => 'Short term Investment', 'type' => 'asset'],
            ['name' => 'Intangible Assets', 'slug' => 'v_assets', 'description' => 'Intangible Assets', 'type' => 'asset'],
            ['name' => 'Other Assets', 'slug' => 'other_assets', 'description' => 'Other Assets', 'type' => 'asset'],

            ['name' => 'Sales Revenue', 'slug' => 'sales_revenue', 'description' => 'Sales Revenue', 'type' => 'income'],
            ['name' => 'Service Revenue', 'slug' => 'service_revenue', 'description' => 'Service Revenue', 'type' => 'income'],
            ['name' => 'Rental Income', 'slug' => 'rental_income', 'description' => 'Rental Income', 'type' => 'income'],
            ['name' => 'Interest Income', 'slug' => 'interest_income', 'description' => 'Interest Income', 'type' => 'income'],
            ['name' => 'Commission Income', 'slug' => 'commission_income', 'description' => 'Commission Income', 'type' => 'income'],
            ['name' => 'Royalty Income', 'slug' => 'royalty_income', 'description' => 'Royalty Income', 'type' => 'income'],
            ['name' => 'Dividend Income', 'slug' => 'dividend_income', 'description' => 'Dividend Income', 'type' => 'income'],
            ['name' => 'Advertising Revenue', 'slug' => 'advertising_revenue', 'description' => 'Advertising Revenue', 'type' => 'income'],
            ['name' => 'Subscription Revenue', 'slug' => 'subscription_revenue', 'description' => 'Subscription Revenue', 'type' => 'income'],
            ['name' => 'Licensing Income', 'slug' => 'licensing_income', 'description' => 'Licensing Income', 'type' => 'income'],
            ['name' => 'Consultation Fees', 'slug' => 'consultation_fees', 'description' => 'Consultation Fees', 'type' => 'income'],
            ['name' => 'Membership Fees', 'slug' => 'membership_fees', 'description' => 'Membership Fees', 'type' => 'income'],
            ['name' => 'Sponsorship Revenue', 'slug' => 'sponsorship_revenue', 'description' => 'Sponsorship Revenue', 'type' => 'income'],
            ['name' => 'Grants and Contributions', 'slug' => 'grants_and_contributions', 'description' => 'Grants and Contributions', 'type' => 'income'],
            ['name' => 'Asset Disposal Income', 'slug' => 'disposal_income', 'description' => 'Asset Disposal Income', 'type' => 'income'],
            ['name' => 'Rebates and Discounts Recovered', 'slug' => 'r_d_recovered', 'description' => 'Rebates and Discounts Recovered', 'type' => 'income'],
            ['name' => 'Other Income', 'slug' => 'other_income', 'description' => 'Other Income', 'type' => 'income'],


            ['name' => 'Cost of Goods Sold (COGS)', 'slug' => 'cogs', 'description' => 'Cost of Goods Sold (COGS)', 'type' => 'expense'],
            ['name' => 'Labor Costs', 'slug' => 'labor_costs', 'description' => 'Labor Costs', 'type' => 'expense'],
            ['name' => 'Rent or Lease Expenses', 'slug' => 'rent_or_lease', 'description' => 'Rent or Lease Expenses', 'type' => 'expense'],
            ['name' => 'Utilities Expenses', 'slug' => 'utilities_expenses', 'description' => 'Utilities Expenses', 'type' => 'expense'],
            ['name' => 'Supplies', 'slug' => 'supplies', 'description' => 'Supplies', 'type' => 'expense'],
            ['name' => 'Marketing and Advertising Expenses', 'slug' => 'marketing_advertising', 'description' => 'Marketing and Advertising Expenses', 'type' => 'expense'],
            ['name' => 'Professional Fees (Legal, Accounting, Consulting)', 'slug' => 'professional_fees', 'description' => 'Professional Fees (Legal, Accounting, Consulting)', 'type' => 'expense'],
            ['name' => 'Insurance Expenses', 'slug' => 'insurance_expenses', 'description' => 'Insurance Expenses', 'type' => 'expense'],
            ['name' => 'Maintenance and Repairs Expenses', 'slug' => 'maintenance_repairs', 'description' => 'Maintenance and Repairs Expenses', 'type' => 'expense'],
            ['name' => 'Travel and Entertainment Expenses', 'slug' => 'entertainment_expenses', 'description' => 'Travel and Entertainment Expenses', 'type' => 'expense'],
            ['name' => 'Taxes (Income, Property, Sales)', 'slug' => 'taxes', 'description' => 'Taxes (Income, Property, Sales)', 'type' => 'expense'],
            ['name' => 'Depreciation and Amortization', 'slug' => 'depreciation', 'description' => 'Depreciation and Amortization', 'type' => 'expense'],
            ['name' => 'Interest Expenses', 'slug' => 'interest_expenses', 'description' => 'Interest Expenses', 'type' => 'expense'],
            ['name' => 'Bank Charges and Fees', 'slug' => 'bank_fees', 'description' => 'Bank Charges and Fees', 'type' => 'expense'],
            ['name' => 'Software Subscriptions and Licenses', 'slug' => 'software_subs_licenses', 'description' => 'Software Subscriptions and Licenses', 'type' => 'expense'],
            ['name' => 'Equipment Rental Expenses', 'slug' => 'equipment_rental_expenses', 'description' => 'Equipment Rental Expenses', 'type' => 'expense'],
            ['name' => 'Bad Debt Expenses', 'slug' => 'bad_debt_expenses', 'description' => 'Bad Debt Expenses', 'type' => 'expense'],
            ['name' => 'Salaries, Wages and Bonuses', 'slug' => 'salaries_bonuses', 'description' => 'Salaries, Wages and Bonuses', 'type' => 'expense'],
            ['name' => 'Employee Benefits', 'slug' => 'employee_benefits', 'description' => 'Employee Benefits', 'type' => 'expense'],
            ['name' => 'Research and Development Expenses', 'slug' => 'dev_expenses', 'description' => 'Research and Development Expenses', 'type' => 'expense'],
            ['name' => 'Training and Education Expenses', 'slug' => 'training_expenses', 'description' => 'Training and Education Expenses', 'type' => 'expense'],
            ['name' => 'Inventory Costs', 'slug' => 'inventory_costs', 'description' => 'Inventory Costs', 'type' => 'expense'],
            ['name' => 'Packaging Expenses', 'slug' => 'packaging_expenses', 'description' => 'Packaging Expenses', 'type' => 'expense'],
            ['name' => 'Other Expenses', 'slug' => 'other_expenses', 'description' => 'Other Expenses', 'type' => 'expense'],


        ];

        // Loop through the categories and insert them into the database
        foreach ($categories as $category) {
            DB::table('inventory_categories')->insert($category);
        }
    }
}
