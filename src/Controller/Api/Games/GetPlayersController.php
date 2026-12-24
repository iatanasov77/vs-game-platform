<?php namespace App\Controller\Api\Games;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Liip\ImagineBundle\Imagine\Cache\CacheManager as LiipImagineCacheManager;

use App\Entity\GamePlayer;
use App\Component\Dto\GamePlayerDto;

class GetPlayersController extends AbstractController
{
    /** @var RepositoryInterface */
    private $playersRepository;
    
    /** @var LiipImagineCacheManager */
    private $imagineCacheManager;
    
    public function __construct(
        RepositoryInterface $playersRepository,
        LiipImagineCacheManager $imagineCacheManager
    ) {
        $this->playersRepository    = $playersRepository;
        $this->imagineCacheManager  = $imagineCacheManager;
    }
    
    public function __invoke( Request $request ): JsonResponse
    {
        $players    = $this->playersRepository->findAll();
        
        $response = [];
        foreach ( $players as $player ) {
            if ( ! $player->getUser() ) {
                continue;
            }
            $response[] = $this->createResponseBody( $player );
        }
        
        return new JsonResponse( $response );
    }
    
    private function createResponseBody( GamePlayer $playerEntity ): GamePlayerDto
    {
        $player = new GamePlayerDto();
        
        /*
        $photoUrl = $this->imagineCacheManager->getBrowserPath(
            $playerEntity->getAvatarPath(),
            'users_crud_index_thumb'
        );
        */
        
        $player->id         = $playerEntity->getId();
        $player->type       = $playerEntity->getType();
        $player->name       = $playerEntity->getName();
        $player->email      = $playerEntity->getEmail();
        $player->photoUrl   = ''; // $photoUrl,
        
        $player->connected  = (
            $playerEntity->getUser() &&
            $playerEntity->getUser()->getMercureConnection() &&
            $playerEntity->getUser()->getMercureConnection()->isActive()
        );
        
        $mercureConnection = $playerEntity->getUser()->getMercureConnection();
        if ( $mercureConnection && $mercureConnection->getLastActivity() ) {
            $player->lastActivity = $mercureConnection->getLastActivity()->getTimestamp();
        }
        
        return $player;
    }
}
