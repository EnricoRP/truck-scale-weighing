<?php

return [
    'ws_server' => env('WS_SERVER', '192.168.116.210'),
    'ws_port' => env('WS_PORT', '1337'),
    'ws_path' => env('WS_PATH', '/websocket'),
    'plc_http_url' => env('PLC_HTTP_URL', 'http://127.0.0.1:8001'),
];
