<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Excluded Accounts
    |--------------------------------------------------------------------------
    |
    | User login emails that never receive automatic leave: neither the
    | monthly policy accrual nor the yearly seniority leave. Only active
    | Permanent or Contract employees receive automatic leave.
    |
    */

    'excluded_emails' => [
        'admin@erp.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | Approve-All Accounts
    |--------------------------------------------------------------------------
    |
    | User login emails (admin, HR admin) that may approve or reject the leave
    | applications of every employee, including their own. Each account must be
    | linked to an employee. only User::canApproveAllLeave() reads this list.
    |
    */

    'approve_all_emails' => [
        'admin@erp.com',
        'n_phuonganh@thk-hd.vn',
    ],

    /*
    |--------------------------------------------------------------------------
    | Seniority Leave
    |--------------------------------------------------------------------------
    |
    | The `leave:grant-seniority` command runs on January 1st and credits
    | `days` once, and only once per employee, to the `leave_type_code` balance
    | of every employee who has worked at least `min_years` full years (by
    | date_of_joining) on that day. It is not limited by max_days_per_year.
    |
    */

    'seniority' => [
        'leave_type_code' => 'AL',
        'min_years' => 3,
        'days' => 1,
    ],

];
