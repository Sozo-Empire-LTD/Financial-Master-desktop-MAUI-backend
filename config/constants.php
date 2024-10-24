<?php

return [
    'USER_STATUS' => ['active', 'suspended', 'unconfirmed'],
    'TRANSACTION_TYPE' => ['Sales', 'Purchase', 'Expense', 'Income', 'Defect', 'TransferOut', 'TransferIn', 'Service'],
    'STATUS' => ['active', 'suspended', 'pending', 'deleted'],
    'TYPES' => ['NORMAL', 'TRANSFER', 'SERVICE'],
    'SALES_STATUS' => ['Paid', 'Awaiting Approval', 'Payment failed', 'Cash On Delivery', 'Fulfilled', 'Unfulfilled', 'Denied'],
    'EXPENSES_STATUS' => ['spent', 'cancelled', 'pending', 'suspended'],
    'BUSINESS_TYPE' => ['Organisation', 'Shop', 'Service Business'],
    'ITEMTYPE' => ['color', 'size', 'quality', 'others'],
    'PERMISSION_GROUPS' => [
        ['id' => '1', 'name' => 'Users'],
        ['id' => '2', 'name' => 'Shops'],
        ['id' => '3', 'name' => 'Products'],
        ['id' => '4', 'name' => 'Categories'],
        ['id' => '5', 'name' => 'Sales'],
        ['id' => '6', 'name' => 'Organisation'],
        ['id' => '7', 'name' => 'Roles'],
        ['id' => '8', 'name' => 'Expenses'],
        ['id' => '9', 'name' => 'Income'],
        ['id' => '10', 'name' => 'Purchases'],
        ['id' => '11', 'name' => 'Defects'],
        ['id' => '12', 'name' => 'Promotion'],
        ['id' => '13', 'name' => 'Transfers'],
        ['id' => '14', 'name' => 'Reports'],
        ['id' => '15', 'name' => 'PurchaseOrder'],
        ['id' => '16', 'name' => 'Cashier'],
        ['id' => '17', 'name' => 'Attendant'],
        ['id' => '18', 'name' => 'Split'],
        ['id' => '19', 'name' => 'Ticket'],
        ['id' => '20', 'name' => 'Transaction'],
        ['id' => '21', 'name' => 'Assets'],
        ['id' => '22', 'name' => 'Liabilities'],
        ['id' => '23', 'name' => 'Services'],

    ],
    'COMMON_PERMISSION' => ['See', 'Create', 'Update', 'Delete', 'Suspend', 'Activate'],
    
    'TRANSACTION_PERMISSION' => ['Validate', 'Activate'],
    'ROLES' => ['Admin', 'ShopAdmin'],

    'ASSETS' => [
        'Prepaid Expenses',
        'Property,Plant,Equipment',
        'Long term Investment',
        'Short term Investment',
        'Intangible Assets',
        'Others',
    ],

    'FREQUENCY' => ['daily', 'weekly', 'monthly', 'quarterly', 'semiannually', 'annually'],

];
