<?php

/*
| A Boardly nem használ háttérsort: a feladatok azonnal, a kérésen belül futnak (sync).
| Így az adatbázisban sincs szükség a keretrendszer sortábláira.
*/

return [

    'default' => env('QUEUE_CONNECTION', 'sync'),

    'connections' => [
        'sync' => [
            'driver' => 'sync',
        ],
    ],

    'failed' => [
        'driver' => 'null',
    ],

];
