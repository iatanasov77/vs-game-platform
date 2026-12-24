<?php namespace App\Component\Dto;

class GamePlayerDto
{
    public int $id;
    public string $type;
    public string $name;
    public string $photoUrl;
    public bool $connected;
    public int $lastActivity; // in timestamp
}
