<?php namespace App\Component\ServerSentEvent\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use App\Component\ServerSentEvent\MercurePublisher;
use App\Component\Logger\MercureLogger;
use App\Component\ServerSentEvent\Message\AddAiPlayerMessage;

#[AsMessageHandler]
class AddAiPlayerHandler
{
    /** @var MercureLogger */
    private $logger;
    
    /** @var MercurePublisher */
    private $mercurePublisher;
    
    public function __construct(
        MercureLogger $logger,
        HubInterface $mercurePublisher
    ) {
        $this->logger           = $logger;
        $this->mercurePublisher = $mercurePublisher;
    }
    
    public function __invoke( AddAiPlayerMessage $message )
    {
        $lobbyId = $message->getLobbyId();
        // var_dump( $lobbyId ); die;
        
        // 1. Simulate human latency (makes the bot feel real)
        \usleep( \rand( 500000, 1500000 ) );
        
        // 2. Fetch current lobby from Redis & add the AI player
        // $lobby = $this->redis->get($lobbyId);
        $aiPlayer = [
            'id' => 'ai-' . uniqid(),
            'name' => 'Bot_' . ['Alpha', 'Bravo', 'Charlie'][array_rand(['Alpha', 'Bravo', 'Charlie'])],
            'is_ai' => true
        ];
        // $lobby['players'][] = $aiPlayer;
        // $this->redis->set($lobbyId, $lobby);
        
        $publishData = ['event' => 'player_joined', 'player' => $aiPlayer];
        $this->mercurePublisher->publishData( "https://yourdomain.com{$lobbyId}", $publishData );
    }
}
