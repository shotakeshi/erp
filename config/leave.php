<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Approve-All Accounts
    |--------------------------------------------------------------------------
    |
    | User login emails (admin, HR admin) that may approve or reject the leave
    | applications of every employee except their own. Each account must be
    | linked to an employee. Only User::canApproveAllLeave() reads this list.
    |
    */

    'approve_all_emails' => [
        'admin@erp.com',
        'n_phuonganh@thk-hd.vn',
        'd_ngocthu@thk-hd.vn',
    ],

    /*
    |--------------------------------------------------------------------------
    | Seniority Leave
    |--------------------------------------------------------------------------
    |
    | The `leave:grant-seniority` command runs daily and credits `days` once
    | per year to the `leave_type_code` balance of every employee who has
    | worked at least `min_years` full years (by date_of_joining): on the day
    | they complete them, then on January 1st of each following year. It is
    | not limited by max_days_per_year.
    |
    */

    'seniority' => [
        'leave_type_code' => 'AL',
        'min_years' => 3,
        'days' => 1,
    ],

    /*
    |--------------------------------------------------------------------------
    | Carry Forward
    |--------------------------------------------------------------------------
    |
    | Last day (MM-DD) of the new year on which leave carried from the previous
    | year can be used. It is copied to each balance when the days are credited,
    | so a change only applies to days carried afterwards.
    |
    */

    'carry_forward' => [
        'expires_on' => '03-31',
    ],

];
