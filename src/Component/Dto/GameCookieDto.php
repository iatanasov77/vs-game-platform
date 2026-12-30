<?php namespace App\Component\Dto;

use App\Component\Type\PlayerColor;
use App\Component\Type\PlayerPosition;

/**
 * Stored as a cookie on the client to enable reconnects.
 */
class GameCookieDto
{
    /** @var string */
    public string $id;
    
    /** @var string */
    public string $game;
    
    /** @var PlayerColor */
    public PlayerColor $myColor;
    
    /** @var PlayerPosition */
    public PlayerPosition $myPosition;
    
    /** @var PlayerPosition */
    public ?PlayerPosition $dummyPlayer;
    
    public function __toString(): string
    {
        return $this->id + " " + $this->color;
    }
}
