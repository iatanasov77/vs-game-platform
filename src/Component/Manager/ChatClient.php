<?php namespace App\Component\Manager;

use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Vankosoft\WebsocketBundle\Websocket\Connection\ReactFunctions;
use Vankosoft\WebsocketBundle\Websocket\Client\WebsocketClientInterface;
use Vankosoft\WebsocketBundle\Websocket\Message\Frame;

use App\Component\Logger\ChatLogger;
use App\EventListener\Event\ChatMessageReceivedEvent;

// DTO Objects
use App\Component\Dto\chat\ChatDto;
use App\Component\Dto\chat\ChatMessageDto;
use App\Component\Dto\chat\ChatUsersDto;
use App\Component\Dto\chat\LeftChatDto;

final class ChatClient
{
    use ReactFunctions;
    
    /** @var int */
    public $UserId;
    
    /** @var string */
    public $UserName;
    
    /** @var WebsocketClientInterface */
    public $Socket;
    
    /** @var ChatLogger */
    private $logger;
    
    /** @var SerializerInterface */
    private $serializer;
    
    /** @var EventDispatcherInterface */
    private $eventDispatcher;
    
    /** @var \DateTime */
    private $ThrottleTime;
    
    public function __construct(
        int $userId,
        string $userName,
        WebsocketClientInterface $socket,
        ChatLogger $logger,
        SerializerInterface $serializer,
        EventDispatcherInterface $eventDispatcher
        ) {
            $this->UserId           = $userId;
            $this->UserName         = $userName;
            $this->Socket           = $socket;
            
            $this->logger           = $logger;
            $this->serializer       = $serializer;
            $this->eventDispatcher  = $eventDispatcher;
            
            $this->ThrottleTime     = new \DateTime();
    }
    
    // internal event DtoReceivedEvent MessageReceived;
    
    public function ListenOn(): void
    {
        while (
            $this->Socket->State != WebSocketState::Closed &&
            $this->Socket->State != WebSocketState::Aborted &&
            $this->Socket->State != WebSocketState::CloseReceived
            ) {
                // var text = await ReceiveText();
                $text = '';
                // $this->ReactAsync( [$this, 'ReceiveTextCallback'], $text );
                
                if ( $text != null && \strlen( $text ) > 0 ) {
                    $this->logger->log( "Received: {$text}" );
                    try {
                        $dto = $this->serializer->deserialize( $text, ChatDto::class, JsonEncoder::FORMAT );
                        if ( $dto->type == ChatMessageDto::class ) {
                            $receivedDto = $this->serializer->deserialize( $text, ChatMessageDto::class, JsonEncoder::FORMAT );
                            $this->eventDispatcher->dispatch( new ChatMessageReceivedEvent( $this, $receivedDto ), ChatMessageReceivedEvent::NAME );
                        } elseif ( $dto->type == ChatUsersDto::class ) {
                            $receivedDto = $this->serializer->deserialize( $text, ChatUsersDto::class, JsonEncoder::FORMAT );
                            $this->eventDispatcher->dispatch( new ChatMessageReceivedEvent( $this, $receivedDto ), ChatMessageReceivedEvent::NAME );
                            
                        } elseif ( $dto->type == LeftChatDto::class ) {
                            $receivedDto = $this->serializer->deserialize( $text, LeftChatDto::class, JsonEncoder::FORMAT );
                            $this->eventDispatcher->dispatch( new ChatMessageReceivedEvent( $this, $receivedDto ), ChatMessageReceivedEvent::NAME );
                        }
                    } catch ( \Exception $e ) {
                        $this->logger->log( $e, "Failed to parse Action text {$text}" );
                    }
                }
            }
    }
    
    public function Send( object $obj ): void
    {
        //$this->logger->log( 'Game ' . print_r( $obj, true ), 'ChatClient' );
        
        $sendObject = \get_class( $obj );
        $this->logger->log( "Sending {$sendObject}.", 'ChatClient' );
        
        if ( ! $this->Socket || $this->Socket->State != WebSocketState::Open ) {
            $this->logger->log( "Cannot send to socket, connection was lost.", 'ChatClient' );
            return;
        }
        
        // , [JsonEncode::OPTIONS => JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT]
        $json = $this->serializer->serialize( $obj, JsonEncoder::FORMAT );
        $this->logger->log( "Sending to client {$json}", 'WebsocketSend' );
        
        try {
            $this->Socket->send( $obj );
        } catch ( \Exception $exc ) {
            $this->logger->log( "Failed to send socket data. Exception: {$exc->getMessage()}", 'ChatClient' );
        }
    }
    
    public function Disconnect(): void
    {
        $this->logger->log( "Closing chat socket for {$this->UserName}" );
        $this->Socket->close( Frame::CLOSE_NORMAL );
    }
    
    private function ReceiveTextCallback( &$text ): string
    {
        $text = $this->ReceiveText();
    }
    /*
     private function ReceiveText(): string
     {
     var buffer = new byte[512];
     var sb = new StringBuilder();
     WebSocketReceiveResult result = null;
     while ( result == null || ( ! result.EndOfMessage && ! result.CloseStatus.HasValue ) )
     {
     try
     {
     result = await Socket.ReceiveAsync(new ArraySegment<byte>(buffer), CancellationToken.None);
     
     var text = Encoding.UTF8.GetString(buffer.Take(result.Count).ToArray());
     sb.Append(text);
     }
     catch (Exception exc)
     {
     Logger.LogError($"Can't receive data from socket. Error: {exc.ToString()}");
     return "";
     }
     }
     
     var pace = DateTime.Now - ThrottleTime;
     ThrottleTime = DateTime.Now;
     // flooding is just ignored
     if (pace < TimeSpan.FromSeconds(0.5))
     return "";
     
     // messages to long are ignored
     if (sb.Length > 250)
     return "";
     
     return sb.ToString();
     }
     */
}
