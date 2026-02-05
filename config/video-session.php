<?php

return [
    /**Video session lifetime (minutes) after this minutes session is not active, default 15 minute  **/
    'lifetime' => env('VIDEO_SESSION_LIFE_TIME', 15),
    /**Video segment lifetime (secund) after this secund token is not active, default 15 minute  **/
    'segment_lifetime' => env('VIDEO_SEGMENT_LIFE_TIME', 15),
];
