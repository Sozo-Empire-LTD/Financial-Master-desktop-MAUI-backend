<?php

return [
    'USER_STATUS' => ['active','suspended','unconfirmed'],
    'TRANSACTION_TYPE' => ['Sales','Purchase','Expense','Income','Defect'],
    'STATUS' => ['active','suspended','pending'],
    'SALES_STATUS' => ['Paid','Awaiting Authorization','Payment failed','Cash On Delivery','Fulfilled','Unfulfilled'],
    'EXPENSES_STATUS' => ['spent','cancelled','pending','suspended'],
    'BUSINESS_TYPE' => ['Organisation','Shop'],
    'ITEMTYPE'=> ['color','size','quality','others'],
    'PERMISSION_GROUPS' => [
                              ['id' => '1','name' => 'Users'],
                              ['id' => '2','name' => 'Shops'],
                              ['id' => '3','name' => 'Products'],
                              ['id' => '4','name' => 'Categories'],
                              ['id' => '5','name' => 'Sales'],
                              ['id' => '6','name' => 'Organisation'],
                              ['id' => '7','name' => 'Roles'],
                              ['id' => '8','name' => 'Expenses'],
                              ['id' => '9','name' => 'Income'],
                              ['id' => '10','name' => 'Purchases'],
                              ['id' => '11','name' => 'Defects'],
                              ['id' => '12','name' => 'Promotion'],
                              ['id' => '13','name' => 'Transfers'],
                           ],
    'COMMON_PERMISSION' => ['See','Create','Update','Delete','Suspend','Activate'],
    'TRANSACTION_PERMISSION' => ['Validate','Activate'],
    'ROLES' => ['Admin','ShopAdmin'],
];
