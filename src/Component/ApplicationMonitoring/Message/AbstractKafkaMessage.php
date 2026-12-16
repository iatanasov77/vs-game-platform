<?php namespace App\Component\ApplicationMonitoring\Message;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\MessengerMessageInterface;

class AbstractKafkaMessage implements MessengerMessageInterface
{
    /** @var string | null */
    protected $topic = null;
    
    public function __construct( protected string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
    
    public function getTopic(): string | null
    {
        return $this->topic;
    }
    
    public function setTopic( string $topic ): void
    {
        $this->topic = $topic;
    }
}