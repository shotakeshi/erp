<?php
    
    return [
        'chatwork' => [
            'enabled' => (bool) env('CHATWORK_ENABLED', false),
            'api_url' => env('CHATWORK_API_URL', 'https://api.chatwork.com/v2'),
            'api_token' => env('CHATWORK_API_TOKEN'),
            'connect_timeout' => (int) env('CHATWORK_CONNECT_TIMEOUT', 15),
            'timeout' => (int) env('CHATWORK_TIMEOUT', 30),
            
            'rooms' => [
                'leave' => [
                    'submitted' => env('CHATWORK_LEAVE_ROOM_ID'),
                    'approved' => env('CHATWORK_LEAVE_ROOM_ID'),
                ],
            ],
        ],
    
    ];