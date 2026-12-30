<?php namespace App\EventListener\Event;

use App\Component\Manager\ChatClient;
use App\Component\Dto\chat\ChatDto;

final class ChatMessageReceivedEvent
{
    public const NAME   = 'app.chat_message_received';
    
    /** @var ChatClient */
    private $sender;
    
    /** @var ChatDto */
    private $dto;
    
    public function __construct( ChatClient $sender, ChatDto $dto )
    {
        $this->sender   = $sender;
        $this->dto      = $dto;
    }
    
    public function getSender(): ChatClient
    {
        return $this->sender;
    }
    
    public function getDto(): ChatDto
    {
        return $this->dto;
    }
}