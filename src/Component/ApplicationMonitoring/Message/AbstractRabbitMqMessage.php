<?php namespace App\Component\ApplicationMonitoring\Message;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\MessengerMessageInterface;

class AbstractRabbitMqMessage implements MessengerMessageInterface
{
    /** @var string | null */
    protected $exchange = null;
    
    /** @var string | null */
    protected $routingKey = null;
    
    public function __construct( protected string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
    
    public function getExchange(): string | null
    {
        return $this->exchange;
    }
    
    public function setExchange( string $exchange ): void
    {
        $this->exchange = $exchange;
    }
    
    public function getRoutingKey(): string | null
    {
        return $this->routingKey;
    }
    
    public function setRoutingKey( string $routingKey ): void
    {
        $this->routingKey = $routingKey;
    }
}