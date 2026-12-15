<?php namespace App\Component\ApplicationMonitoring\Message;

use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Message\MessengerMessageInterface;

final class KafkaTopicDemoMessage implements MessengerMessageInterface
{
    public function __construct( private string $content )
    {
    }
    
    public function getContent(): string
    {
        return $this->content;
    }
}