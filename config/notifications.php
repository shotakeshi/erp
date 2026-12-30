<?php

return [
    'chatwork' => [
        'enabled' => (bool) env('CHATWORK_ENABLED', false),
        'api_url' => env('CHATWORK_API_URL', 'https://api.chatwork.com/v2'),
        'api_token' => env('CHATWORK_API_TOKEN'),
        'connect_timeout' => (int) env('CHATWORK_CONNECT_TIMEOUT', 15),
        'timeout' => (int) env('CHATWORK_TIMEOUT', 30),

        'rooms' => [
            'leave' => env('CHATWORK_LEAVE_ROOM_ID'),
        ],

        'accounts' => [
            'h_anhhieu@thk-hd.vn' => ['account_id' => 9685160, 'name' => '[HCM] - Hà Anh Hiếu - PM'],
            'p_vannam@thk-hd.vn' => ['account_id' => 9738174, 'name' => '[HCM] - Phạm Văn Nam - Team Leader'],
            'v_tientoan@thk-hd.vn' => ['account_id' => 9685165, 'name' => 'Võ Tiến Toàn - Team Leader'],
            't_hoangnam@thk-hd.vn' => ['account_id' => 9898885, 'name' => '[HCM] - Trương Hoàng Nam - Team Leader'],
            'p_quocthang@thk-hd.vn' => ['account_id' => 9647195, 'name' => '[HCM] - Phạm Quốc Thắng - Team Leader'],
            'n_vannhan@thk-hd.vn' => ['account_id' => 10059157, 'name' => '[HCM] - Nguyễn Văn Nhàn - Team Leader'],
            'n_phuonganh@thk-hd.vn' => ['account_id' => 9608622, 'name' => '[HCM] - Nguyen Uyen Phuong Anh (アン) - HRM'],
            'd_ngocthu@thk-hd.vn' => ['account_id' => 9634519, 'name' => '[HCM] Dang Ngoc Thu- HR'],
        ],

        'hr_emails' => [
            'n_phuonganh@thk-hd.vn',
            'd_ngocthu@thk-hd.vn',
        ],
    ],
];
