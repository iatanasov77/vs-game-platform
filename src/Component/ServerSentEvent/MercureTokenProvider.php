<?php namespace App\Component\ServerSentEvent;

use Symfony\Component\Mercure\Jwt\TokenProviderInterface;
use Symfony\Component\Mercure\Jwt\TokenFactoryInterface;
use Symfony\Component\Mercure\Jwt\Grant;

final class MercureTokenProvider implements TokenProviderInterface
{
    /** @var TokenFactoryInterface */
    private $jwtFactory;
    
    /** @var string */
    private $publicUrl;
    
    /** @var string */
    private $publishUrl;
    
    /** @var string */
    private $audiencehUrl;
    
    public function __construct(
        TokenFactoryInterface $jwtFactory,
        string $publicUrl,
        string $publishUrl,
        string $audiencehUrl
    ) {
        $this->jwtFactory   = $jwtFactory;
        $this->publicUrl    = $publicUrl;
        $this->publishUrl   = $publishUrl;
        $this->audiencehUrl = $audiencehUrl;
    }
    
    public function getJwt(): string
    {
        return $this->jwtFactory->create(
            [
                new Grant( [Grant::ACTION_PUBLISH], ['*'] ),
                new Grant( [Grant::ACTION_SUBSCRIBE], ['*'] ),
                new Grant( ['payload'], [] ),
            ],
            [
                'aud'       => $this->audiencehUrl,
                'iss'       => 'https://localhost',
                'client_id' => 'https://localhost',
                'sub'       => 'my-service-subject',    // Here Should Set: urn:uuid ...
            ]
        );
    }
    
    public function getPublicUrl(): string
    {
        return $this->publicUrl;
    }
}
