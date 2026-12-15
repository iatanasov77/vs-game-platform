<?php namespace App\Component\ApplicationMonitoring\Handler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

use App\Component\ApplicationMonitoring\Message\RabbitMqDirectLogsMessage;

#[AsMessageHandler]
final class RabbitMqDirectLogsHandler
{
    /** @var string */
    private $agentMail;
    
    /** @var ParameterBagInterface */
    private $params;
    
    /** @var MailerInterface */
    private $mailer;
    
    public function __construct(
        ParameterBagInterface $params,
        MailerInterface $mailer
    ) {
        $this->params       = $params;
        $this->mailer       = $mailer;
        
        $this->agentMail    = $this->params->get( 'vs_application.agent_target_email' );
    }
    
    public function __invoke( RabbitMqDirectLogsMessage $message )
    {
        \print_r( "RabbitMqDirectLogsoHandler handled the message: {$message->getContent()}" );
        
        $email = ( new TemplatedEmail() )
                ->from( $this->agentMail )
                ->to( $this->agentMail )
                ->priority( Email::PRIORITY_HIGH )
                ->subject( "[VankoSoft Monitoring] RabbitMqDirectLogs Message" )
                ->htmlTemplate( '@VSApplication/ApplicationMonitoring/rabbitmq_message.html.twig' )
                ->context([
                    'exchange'      => $message->getExchange(),
                    'routingKey'    => $message->getRoutingKey(),
                    'message'       => $message->getContent(),
                ]);
        
        $this->mailer->send( $email );
    }
}