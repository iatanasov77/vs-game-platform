<?php namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\Persistence\ManagerRegistry;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Vankosoft\ApplicationBundle\Component\Status;

class UpdateUserActivityController extends AbstractController
{
    /** @var ManagerRegistry */
    private $doctrine;
    
    /** @var RepositoryInterface */
    private $mercureConnectionsRepository;
    
    public function __construct( ManagerRegistry $doctrine, RepositoryInterface $mercureConnectionsRepository )
    {
        $this->doctrine                     = $doctrine;
        $this->mercureConnectionsRepository = $mercureConnectionsRepository;
    }
    
    public function index( Request $request ): JsonResponse
    {
        $postData = \json_decode( $request->getContent(), true );
        $userMercureConnection = $this->mercureConnectionsRepository->findOneBy( ['user' => $postData['userId']] );
        if ( $userMercureConnection ) {
            $userMercureConnection->setLastActivity( \DateTime::createFromTimestamp( $postData['lastActivity'] ) );
            
            $em = $this->doctrine->getManager();
            $em->persist( $userMercureConnection );
            $em->flush();
        }
        
        $response   = [
            'status'    => Status::STATUS_OK,
            'message'   => 'User Activity Updated.'
        ];
        return new JsonResponse( $response );
    }
}
