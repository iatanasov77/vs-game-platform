<?php namespace App\Component\Dto\Actions;

use App\Component\Dto\GamePlayerDto;

class MercureConnectionActionDto extends MercureActionDto
{
    public function  __construct()
    {
        $this->actionName = MercureActionNames::mercureConnection->value;
    }
    
    public GamePlayerDto $player;
}