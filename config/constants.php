<?php

return [
    'nodejs' => [
        'server' => env('PLC_HTTP_URL', 'http://127.0.0.1:8001'),
        'ws_server' => env('WS_SERVER', '192.168.116.210'),
        'ws_port' => env('WS_PORT', '1337'),
        'ws_path' => env('WS_PATH', '/websocket'),
    ],
    'loadcell' => [
        'minWeight' => 0,
        'maxWeight' => 50000,
    ],
];
