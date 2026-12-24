<?php namespace App\Component\Rules\BoardGame;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Component\Rules\GameInterface;
use App\Component\Logger\GameLogger;
use App\Component\Type\GameState;
use App\Component\Type\PlayerColor;
use App\Component\Rules\BoardGame\Helper as GameHelper;

abstract class Game implements GameInterface
{
    use GameHelper;
    
    /** @var int */
    const ClientCountDown = 40;
    
    /** @var int */
    const TotalThinkTime = 48;
    
    /** @var int */
    public static $DebugValidMoves = 0;
    
    /** @var string */
    public $Id;
    
    /** @var string */
    public $GameCode;
    
    /** @var array | Player[] */
    public array $Players;
    
    /** @var Player */
    public $BlackPlayer;
    
    /** @var Player */
    public $WhitePlayer;
    
    /** @var PlayerColor */
    public $CurrentPlayer;
    
    /** @var GameState */
    public $PlayState = GameState::firstThrow;
    
    /** @var \DateTime */
    public $Created;
    
    /** @var \DateTime */
    public $ThinkStart;
    
    /** @var int */
    public $GoldMultiplier;
    
    /** @var bool */
    public $IsGoldGame;
    
    /** @var PlayerColor */
    public $LastDoubler = null;
    
    /** @var int */
    public $Stake;
    
    /** @var int */
    public $WhiteStarts = 0;
    
    /** @var int */
    public $BlackStarts = 0;
    
    /** @var GameLogger */
    protected  $logger;
    
    public function __construct( GameLogger $logger )
    {
        $this->logger   = $logger;
    }
    
    /* STATIC FUNCTION
    public static function CalcPointsLeft( Game &$game ): void
    {
        $black = 0;
        $white = 0;
        
        foreach ( $game->Points as $point ) {
            $blackCheckers  = $point->Checkers->filter(
                function( $entry ) {
                    return $entry && $entry->Color === PlayerColor::Black;
                }
            );
            foreach ( $blackCheckers as $ckr ) {
                $black += 25 - $point->BlackNumber;
            }
            
            $whiteCheckers  = $point->Checkers->filter(
                function( $entry ) {
                    return $entry && $entry->Color === PlayerColor::White;
                }
            );
            foreach ( $whiteCheckers as $ckr ) {
                $white += 25 - $point->WhiteNumber;
            }
        }
        
        $game->Players[PlayerColor::Black->value]->PointsLeft = $black;
        $game->Players[PlayerColor::White->value]->PointsLeft = $white;
    }
    */
    public function CalcPointsLeft(): void
    {
        $black = 0;
        $white = 0;
        
        foreach ( $this->Points as $point ) {
            $blackCheckers  = $point->Checkers->filter(
                function( $entry ) {
                    return $entry && $entry->Color === PlayerColor::Black;
                }
                );
            foreach ( $blackCheckers as $ckr ) {
                $black += 25 - $point->BlackNumber;
            }
            
            $whiteCheckers  = $point->Checkers->filter(
                function( $entry ) {
                    return $entry && $entry->Color === PlayerColor::White;
                }
                );
            foreach ( $whiteCheckers as $ckr ) {
                $white += 25 - $point->WhiteNumber;
            }
        }
        
        $this->logger->log( "Black Left Points: {$black}", 'GameManager' );
        $this->Players[PlayerColor::Black->value]->PointsLeft = $black;
        $this->Players[PlayerColor::White->value]->PointsLeft = $white;
    }
    
    abstract public function SetStartPosition(): void;
    
    abstract public function GenerateMoves(): array;
    
    public function SwitchPlayer(): void
    {
        $this->logger->log( 'SwitchPlayer Called !!!', 'SwitchPlayer' );
        $this->CurrentPlayer = $this->OtherPlayer();
    }
    
    public function OtherPlayer(): PlayerColor
    {
        return $this->CurrentPlayer == PlayerColor::Black ? PlayerColor::White : PlayerColor::Black;
    }
    
    public function ClearCheckers(): void
    {
        foreach ( $this->Points as $point ) {
            $point->Checkers->clear();
        }
    }
    
    public function IsBearingOff( PlayerColor $color ): bool
    {
        // Points that have checkers with the color asked all have higher number than 18
        $colorCheckers  = $this->Points->filter(
            function( $entry ) use ( $color ) {
                $askedColor = false;
                
                foreach ( $entry->Checkers as $checker ) {
                    $askedColor = $checker ? $checker->Color == $color : false;
                }
                
                return $askedColor;
            }
        )->filter(
            function( $entry ) use ( $color ) {
                return $entry->GetNumber( $color ) < 19;
            }
        );
        
        return $colorCheckers->isEmpty(); // all have higher number than 18
    }
    
    public function PlayersPassed(): bool
    {
        $lastBlack = 0;
        $lastWhite = 0;
        
        for ( $i = 0; $i < 25; $i++ ) {
            $checker    = $this->Points[$i]->Checkers->filter(
                function( $entry ) {
                    return $entry && $entry->Color === PlayerColor::Black;
                }
            );
            
            if ( $checker ) {
                $lastBlack = $this->Points[$i]->GetNumber( PlayerColor::Black );
                break;
            }
        }
        
        
        for ( $i = 25 - 1; $i >= 1; $i-- ) {
            $checker    = $this->Points[$i]->Checkers->filter(
                function( $entry ) {
                    return $entry && $entry->Color === PlayerColor::White;
                }
            );
            
            if ( $checker ) {
                $lastWhite = $this->Points[$i]->GetNumber( PlayerColor::Black );
                break;
            }
        }
        
        return $lastBlack > $lastWhite;
    }
    
    public function ReallyStarted(): bool
    {
        return $this->Players[PlayerColor::Black->value]->FirstMoveMade && $this->Players[PlayerColor::White->value]->FirstMoveMade;
    }
    
    protected function ClearMoves( Collection &$moves ): void
    {
        // This will probably make it a lot easier for GC, and might even prevent memory leaks
        foreach ( $moves as $move ) {
            if ( $move->NextMoves != null && ! empty( $move->NextMoves ) ) {
                $this->ClearMoves( $move->NextMoves );
                $move->NextMoves->clear();
            }
        }
        $moves->clear();
    }
    
    abstract protected function _GenerateMoves( Collection &$moves ): void;
}
