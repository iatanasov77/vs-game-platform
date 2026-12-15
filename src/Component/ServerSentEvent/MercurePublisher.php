<?php namespace App\Component\ServerSentEvent;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Discovery;
use Symfony\Component\Mercure\Authorization;
use Symfony\Component\Mercure\Update;

use Symfony\Component\Mercure\Exception\RuntimeException as MercureRuntimeException;
use Symfony\Component\Mercure\Exception\InvalidArgumentException as MercureInvalidArgumentException;

use App\Component\Logger\MercureLogger;

/*
 * Manual: https://symfony.com/doc/current/mercure.html#programmatically-setting-the-cookie
 * 
 * You cannot use the mercure() twig helper and the setCookie() method at the same time (it would set the cookie twice on a single request).
 * Choose either one method or the other.
 */
final class MercurePublisher
{
    /** @var MercureLogger */
    private $logger;
    
    /** @var SerializerInterface */
    private $serializer;
    
    /** @var HubInterface */
    private $hub;
    
    /** @var Discovery */
    private $discovery;
    
    /** @var Authorization */
    private $authorization;
    
    public function __construct(
        MercureLogger $logger,
        SerializerInterface $serializer,
        HubInterface $hub,
        Discovery $discovery,
        Authorization $authorization
    ) {
        $this->logger           = $logger;
        $this->serializer       = $serializer;
        $this->hub              = $hub;
        $this->discovery        = $discovery;
        $this->authorization    = $authorization;
    }
    
    public function publishData( string $topic, $data ): void
    {
        // $publishData    = \json_encode( $data );
        $publishData = $this->serializer->serialize( $data, JsonEncoder::FORMAT );
        
        $update = new Update(
            $topic,
            $publishData,
        );
        
        $this->hub->publish( $update );
        $this->logger->log( "Mercure Publisher Data Published: {$publishData}" );
    }
    
    public function publishRequest( Request $request, Update $update ): void
    {
        try {
            $this->discovery->addLink( $request );
            $this->authorization->setCookie( $request, $update->getTopics() );
            
            $this->hub->publish( $update );
        } catch ( MercureRuntimeException $e ) {
            $this->logger->log( "MercureRuntimeException: {$e->getMessage()}" );
            $this->logger->log( "Exception Trace: {$e->getTraceAsString()}" );
            
            throw $e;
        } catch ( MercureInvalidArgumentException $e ) {
            $this->logger->log( "MercureInvalidArgumentException: {$e->getMessage()}" );
            $this->logger->log( "Exception Trace: {$e->getTraceAsString()}" );
            
            throw $e;
        }
    }
}