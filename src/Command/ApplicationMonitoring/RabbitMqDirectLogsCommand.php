<?php namespace App\Command\ApplicationMonitoring;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Publisher;
use App\Component\ApplicationMonitoring\Message\RabbitMqDirectLogsMessage;

#[AsCommand(
    name: 'vankosoft:monitoring:rabbitmq-direct-logs',
    description: 'Publish RabbitMqDirectLogsMessage to Monitoring.',
    hidden: false
)]
final class RabbitMqDirectLogsCommand extends Command
{
    /** @var Publisher */
    protected $publisher;
    
    public function __construct(
        Publisher $publisher
    ) {
        parent::__construct();
        
        $this->publisher = $publisher;
    }
    
    protected function configure(): void
    {
        $this
            ->setHelp(<<<EOT
Usage: <info>bin/console vankosoft:monitoring:rabbitmq-direct-logs message</info>
EOT
            )
            ->addArgument( 'message', InputArgument::REQUIRED, 'Message String' )
            ->addOption( 'routing-key', null, InputOption::VALUE_OPTIONAL, 'RabbitMQ Exchange Routing Key' )
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $messageString  = $input->getArgument( 'message' );
        $routingKey     = $input->getOption( 'routing-key' );
        $params         = [];
        if ( $routingKey ) {
            $params = ['routingKey' => $routingKey];
        }
        
        $message        = new RabbitMqDirectLogsMessage( $messageString );
        $message->setExchange( 'direct_logs' );
        $message->setRoutingKey( $routingKey );
        
        $this->publisher->publish( $message, $params );
        $output->writeln( 'Monitoring RabbitMqDirectLogsMessage dispatched !' );
        
        return Command::SUCCESS;
    }
}