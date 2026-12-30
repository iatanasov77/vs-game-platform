<?php namespace App\Component;

use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Filesystem\Filesystem;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Vankosoft\UsersBundle\Model\Interfaces\UserInterface;
use Vankosoft\UsersBundle\Security\SecurityBridge;

use Vankosoft\WebsocketBundle\Websocket\Connection\ReactFunctions;
use Vankosoft\WebsocketBundle\Websocket\WebSocketState;
use Vankosoft\WebsocketBundle\Websocket\Client\WebsocketClientInterface;
use Vankosoft\WebsocketBundle\Websocket\Message\Frame;

use App\Component\Logger\ChatLogger;
use App\Component\Manager\ChatClient;
use App\EventListener\Event\ChatMessageReceivedEvent;

// DTO Objects
use App\Component\Dto\chat\ChatDto;
use App\Component\Dto\chat\ChatUsersDto;
use App\Component\Dto\chat\LeftChatDto;

final class ChatService
{
    use ReactFunctions;
    
    /** @var ChatLogger */
    private $logger;
    
    /** @var SerializerInterface */
    private $serializer;
    
    /** @var EventDispatcherInterface */
    private $eventDispatcher;
    
    /** @var RepositoryInterface */
    private $usersRepository;
    
    /** @var SecurityBridge */
    private $securityBridge;
    
    /** @var Collection | ChatClientInterface[] */
    private $AllClients;
    
    public function __construct(
        ChatLogger $logger,
        SerializerInterface $serializer,
        EventDispatcherInterface $eventDispatcher,
        RepositoryInterface $usersRepository,
        SecurityBridge $securityBridge
        ) {
            $this->logger           = $logger;
            $this->serializer       = $serializer;
            $this->eventDispatcher  = $eventDispatcher;
            $this->usersRepository  = $usersRepository;
            $this->securityBridge   = $securityBridge;
            
            $this->AllClients       = new ArrayCollection();
    }
    
    public function Connect( WebsocketClientInterface $webSocket, int $userId, ?string $gameId, ): ?string
    {
        $dbUser = $this->GetDbUser( $userId );
        $this->CleanupClients();
        
        $client = $this->AllClients->filter(
            function( $entry ) use ( $dbUser ) {
                return $entry->UserId && $dbUser->getId();
            }
            );
        
        if ( ! $client ) {
            $client = new ChatClient(
                $dbUser->getId(),
                $dbUser->getUsername(),
                $webSocket,
                $this->logger,
                $this->serializer
                );
            
            // client.MessageReceived += Client_MessageReceived;
            
            $this->AllClients->add( $client );
            $this->SendChatUsers();
            
            $this->logger->log( "Added a new chat client", 'ChatService' );
            
            // entering socket loop
            $this->ReactAsync( [$client, 'ListenOn'] );
            
            //This is the end of the connection
            /*  */
            $this->logger->log( "Chat client disconnected" );
            $this->AllClients->removeElement( $client );
            
            $this->SendChatUsers();
        } else {
            $this->logger->log( "Reuse previous client", 'ChatService' );
            $this->SendChatUsers();
        }
    }
    
    public function Client_MessageReceived( ChatClient $sender, ChatDto $dto ): void
    {
        foreach ( $this->AllClients as $clnt ) {
            $clnt->Send( $dto );
        }
        
        if ( $dto->type == LeftChatDto::class ) {
            $this->AllClients->removeElement( $sender );
            $sender->Disconnect();
        }
    }
    
    private function GetDbUser( $userId ): ?UserInterface
    {
        return $userId ? $this->usersRepository->find( $userId ) : $this->securityBridge->getUser();
    }
    
    private function CleanupClients(): void
    {
        $this->AllClients = $this->AllClients->filter(
            function( $entry ) {
                return $entry->Socket->State == WebSocketState::Open;
            }
            );
    }
    
    private function SendChatUsers(): void
    {
        $users = $this->AllClients->map(
            function( $entry ) {
                return $entry->UserName;
            }
            )->toArray();
            
            $dto = new ChatUsersDto();
            $dto->type = ChatUsersDto::class;
            $dto->users = $users;
            
            foreach ( $this->AllClients as $clnt ) {
                $clnt->Send( $dto );
                
                $this->eventDispatcher->dispatch( new ChatMessageReceivedEvent( $clnt, $dto ), ChatMessageReceivedEvent::NAME );
            }
    }
}
