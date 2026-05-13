<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat_real_time', function ($user, $id) {
    return true;
});

// Broadcast::channel('chat_ban_be_' . $id, function ($user, $id) {
//     return true;
// });
