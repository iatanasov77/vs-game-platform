<?php namespace App\Command\ApplicationMonitoring;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Vankosoft\ApplicationBundle\Component\ApplicationMonitoring\Publisher;
use App\Component\ApplicationMonitoring\Message\KafkaTopicTestMessage;

#[AsCommand(
    name: 'vankosoft:monitoring:kafka-topic-test',
    description: 'Publish KafkaTopicTestMessage to Monitoring.',
    hidden: false
)]
final class KafkaTopicTestCommand extends Command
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
Usage: <info>bin/console vankosoft:monitoring:kafka-topic-test message</info>
EOT
            )
            ->addArgument( 'message', InputArgument::REQUIRED, 'Message String' )
        ;
    }
    
    protected function execute( InputInterface $input, OutputInterface $output ): int
    {
        $messageString  = $input->getArgument( 'message' );
        
        $message        = new KafkaTopicTestMessage( $messageString );
        $message->setTopic( 'test' );
        
        $this->publisher->publish( $message );
        $output->writeln( 'Monitoring KafkaTopicTestMessage dispatched !' );
        
        return Command::SUCCESS;
    }
}