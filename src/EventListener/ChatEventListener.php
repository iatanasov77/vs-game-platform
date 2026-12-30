<?php namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Vankosoft\ApplicationBundle\Component\Context\ApplicationContextInterface;
use App\Component\Logger\ChatLogger;
use App\Component\ChatService;

use App\EventListener\Event\ChatMessageReceivedEvent;

final class ChatEventListener implements EventSubscriberInterface
{
    /** @var ChatLogger */
    private $logger;
    
    /** @var ChatService */
    private $chatService;
    
    public function __construct(
        ChatLogger $logger,
        ChatService $service
    ) {
        $this->logger       = $logger;
        $this->chatService  = $service;
    }
    
    public static function getSubscribedEvents(): array
    {
        return [
            ChatMessageReceivedEvent::NAME  => 'onChatMessageReceived',
        ];
    }
    
    public function onChatMessageReceived( ChatMessageReceivedEvent $event ): void
    {
        $this->logger->log( "ChatMessageReceivedEventListener Message Received !!!", 'GamesEventListener' );
        $this->chatService->Client_MessageReceived( $event->getSender() );
    }
}
