<?php namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Core\AuthenticationEvents;
use Symfony\Component\Security\Core\Event\AuthenticationSuccessEvent;
use Symfony\Component\Security\Http\Event\LogoutEvent;
use Doctrine\Persistence\ManagerRegistry;
use Sylius\Component\Resource\Factory\FactoryInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use App\Component\ServerSentEvent\MercurePublisher;

use App\Component\Dto\Actions\MercureConnectionActionDto;
use App\Component\Dto\GamePlayerDto;
use App\Entity\MercureConnection;

final class AuthenticationListener implements EventSubscriberInterface
{
    /** @var ManagerRegistry */
    private $doctrine;
    
    /** @var RepositoryInterface */
    private $mercureConnectionsRepository;
    
    /** @var FactoryInterface */
    private $mercureConnectionsFactory;
    
    /** @var MercurePublisher */
    private $mercurePublisher;
    
    /** @var string */
    private $apiUrl;
    
    public function __construct(
        ManagerRegistry $doctrine,
        RepositoryInterface $mercureConnectionsRepository,
        FactoryInterface $mercureConnectionsFactory,
        MercurePublisher $mercurePublisher,
        string $apiUrl
    ) {
        $this->doctrine                     = $doctrine;
        $this->mercureConnectionsRepository = $mercureConnectionsRepository;
        $this->mercureConnectionsFactory    = $mercureConnectionsFactory;
        $this->mercurePublisher             = $mercurePublisher;
        $this->apiUrl                       = $apiUrl;
    }
    
    public function onAuthenticationSuccess( AuthenticationSuccessEvent $event ): void
    {
        $user       = $event->getAuthenticationToken()->getUser();
        $connection = $this->mercureConnectionsRepository->findOneBy( ['user' => $user] );
        if ( ! $connection ) {
            $connection = $this->mercureConnectionsFactory->createNew();
            $connection->setUser( $user );
        }
        
        $connection->setActive( true );
        
        $em         = $this->doctrine->getManager();
        $em->persist( $connection );
        $em->flush();
        
        $this->publishConnection( $connection, 'login' );
    }
    
    public function onLogout( LogoutEvent $event ): void
    {
        $token  = $event->getToken();
        if ( $token ) {
            $user   = $token->getUser();
            $connection = $this->mercureConnectionsRepository->findOneBy( ['user' => $user] );
            
            if ( ! $connection ) {
                $connection = $this->mercureConnectionsFactory->createNew();
                $connection->setUser( $user );
            }
            
            $connection->setActive( false );
            
            $em         = $this->doctrine->getManager();
            $em->persist( $connection );
            $em->flush();
            
            $this->publishConnection( $connection, 'logout' );
        }
    }
    
    public static function getSubscribedEvents(): array
    {
        return [
            AuthenticationEvents::AUTHENTICATION_SUCCESS => 'onAuthenticationSuccess',
            LogoutEvent::class => 'onLogout',
        ];
    }
    
    private function publishConnection( MercureConnection $connection, string $action ): void
    {
        // $topic = '/game-play';
        $topic = "{$this->apiUrl}/players";
        
        $player             = new GamePlayerDto();
        $player->id         = $connection->getUser()->getPlayer()->getId();
        $player->type       = 'user';
        $player->name       = $connection->getUser()->getInfo()->getFullName();
        $player->email      = $connection->getUser()->getEmail();
        $player->photoUrl   = ''; // $photoUrl,
        $player->connected  = $action == 'login';
        
        $action         = new MercureConnectionActionDto();
        $action->player = $player;
        
        $this->mercurePublisher->publishData( $topic, $action );
    }
}