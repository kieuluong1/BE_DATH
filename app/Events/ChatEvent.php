<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $message;
    public $id_nguoi_nhan;
    public $id_nguoi_gui;

    public function __construct($message, $id_nguoi_nhan, $id_nguoi_gui = null)
    {
        $this->message = $message;
        $this->id_nguoi_nhan = $id_nguoi_nhan;
        $this->id_nguoi_gui = $id_nguoi_gui;
    }


    public function broadcastOn(): array
    {
        return [
            new Channel('chat_ban_be_' . $this->id_nguoi_nhan),
        ];
    }

    public function broadcastAs(): string
    {
        return 'chatBanBe';
    }
}
