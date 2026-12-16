<?php namespace App\Component\Manager;

use Symfony\Component\HttpClient\Chunk\ServerSentEvent;
use Symfony\Component\HttpClient\EventSourceHttpClient;
use App\Component\ServerSentEvent\MercureTokenProvider;
use App\Component\ServerSentEvent\MercurePublisher;

abstract class AbstractMercureManager implements MercureManagerInterface
{
    /** @var string */
    protected $mercureUrl;
    
    /** @var MercureTokenProvider */
    protected $mercureTokenProvider;
    
    /** @var MercurePublisher */
    protected $mercurePublisher;
    
    public function __construct(
        string $mercureUrl,
        MercureTokenProvider $mercureTokenProvider,
        MercurePublisher $mercurePublisher
    ) {
        $this->mercureUrl           = $mercureUrl;
        $this->mercureTokenProvider = $mercureTokenProvider;
        $this->mercurePublisher     = $mercurePublisher;
    }
    
    /**
     * Manual: https://mercure.rocks/docs/concepts/subscribing#subscribing-to-mercure-from-php-with-symfony-httpclient
     */
    public function Subscribe( string $topic ): void
    {
        $client = new EventSourceHttpClient();
        $source = $client->connect( $this->mercureUrl, [
            'query' => ['match' => $topic],
            'auth_bearer' => $this->mercureTokenProvider->getJwt(),
        ]);
        
        try {
            foreach ( $client->stream( $source ) as $chunk ) {
                if ( $chunk->isTimeout() ) {
                    continue;
                }
                if ( $chunk instanceof ServerSentEvent ) {
                    echo $chunk->getData(), PHP_EOL;
                }
            }
        } finally {
            $source->cancel();
        }
    }
}
