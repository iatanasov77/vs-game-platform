<?php namespace App\Component\Manager;

interface MercureManagerInterface
{
    public function Subscribe( string $topic ): void;
    public function DoAction( string $topic, string $actionText ): string;
}