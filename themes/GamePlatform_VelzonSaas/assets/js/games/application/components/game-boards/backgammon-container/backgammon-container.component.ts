import {
    Component,
    OnInit,
    OnDestroy,
    AfterViewInit,
    OnChanges,
    SimpleChanges,
    Inject,
    ElementRef,
    ChangeDetectorRef,
    Input,
    Output,
    ViewChild,
    HostListener,
    EventEmitter
} from '@angular/core';
import { NgbModal } from '@ng-bootstrap/ng-bootstrap';
import { Observable, Subscription, map } from 'rxjs';
import { Actions, ofType } from '@ngrx/effects';

import { GameVariant } from "@vankosoft/game-platform";

// Dialogs
import { RequirementsDialogComponent } from '../../game-dialogs/requirements-dialog/requirements-dialog.component';
import { GameRoomCreateDialogComponent } from '../../game-dialogs/game-room-create-dialog/game-room-create-dialog.component';
import { GameRoomsDialogComponent } from '../../game-dialogs/game-rooms-dialog/game-rooms-dialog.component';
import { PlayAiQuestionComponent } from '../../game-dialogs/play-ai-question/play-ai-question.component';
import { CreateInviteGameDialogComponent } from '../../game-dialogs/create-invite-game-dialog/create-invite-game-dialog.component';
import { UserLoginDialogComponent } from '../../game-dialogs/user-login-dialog/user-login-dialog.component';

// App State
import { Keys } from '@vankosoft/game-platform';
import { Helper } from '@vankosoft/game-platform';
import { StatusMessage } from '@vankosoft/game-platform';
import { AppStateService } from '../../../state/app-state.service';
import { QueryParamsService } from '../../../state/query-params.service';
import { Busy } from '../../../state/busy';

// Services
import { AuthService } from '../../../services/auth.service';
import { BackgammonService } from '../../../services/websocket/backgammon.service';
import { StatusMessageService } from '../../../services/status-message.service';
import { SoundService } from '../../../services/sound.service';
import { EditorService } from '../../../services/editor.service';
import { TutorialService } from '../../../services/tutorial.service';
import { GamePlayService } from '../../../services/game-play.service';

import { GameCookieDto } from '@vankosoft/game-platform';
import { CookieService } from 'ngx-cookie-service';

// BoardGame Interfaces
import { IAuth } from '@vankosoft/game-platform';
import { UserDto } from '@vankosoft/game-platform';
import { GameState } from '@vankosoft/game-platform';
import { BoardGameDto } from '@vankosoft/game-platform';
import { PlayerColor } from '@vankosoft/game-platform';
import { MoveDto } from '@vankosoft/game-platform';
import { DiceDto } from '@vankosoft/game-platform';

import cssGameString from './backgammon-container.component.scss';
import templateString from './backgammon-container.component.html';

declare var $: any;

declare global {
    interface Window {
        gamePlatformSettings: any;
        NavigationType: any;
    }
}

/**
 * Forked From: https://www.codeproject.com/Articles/5297405/Online-Backgammon
 * Play Original Game: https://backgammon.azurewebsites.net/
 */
@Component({
    standalone: false,
    selector: 'app-backgammon-container',
    
    template: templateString || 'Template Not Loaded !!!',
    styles: [
        cssGameString || 'Game CSS Not Loaded !!!',
    ]
})
export class BackgammonContainerComponent implements OnInit, AfterViewInit, OnDestroy, OnChanges
{
    @Input() lobbyButtonsVisible: boolean   = false;
    @Input() isLoggedIn: boolean            = false;
    @Input() introPlaying: boolean          = false;
    @Input() hasPlayer: boolean             = false;
    
    @Output() lobbyButtonsVisibleChanged    = new EventEmitter<boolean>();
    @Output() isStarted                     = new EventEmitter<boolean>();
    @Output() isPlayAi                      = new EventEmitter<boolean>();
    
    @ViewChild( 'dices' ) dices: ElementRef | undefined;
    @ViewChild( 'backgammonBoardButtons' ) backgammonBoardButtons: ElementRef | undefined;
    @ViewChild( 'messages' ) messages: ElementRef | undefined;
    
    readonly BACKGAMMON_GULBARA = GameVariant.BACKGAMMON_GULBARA;
    game: string;
    
    gameDto$: Observable<BoardGameDto>;
    dices$: Observable<DiceDto[]>;
    playerColor$: Observable<PlayerColor>;
    message$: Observable<StatusMessage>;
    timeLeft$: Observable<number>;
    
    user$: Observable<UserDto>;
    tutorialStep$: Observable<number>;
    gameString$: Observable<string>;
  
    gameSubs: Subscription;
    diceSubs: Subscription;
    rolledSubs: Subscription;
    oponnetDoneSubs: Subscription;
    
    themeName: string;
    
    width = 450;
    height = 450;
    started = false;
    rollButtonClicked = false;
    diceColor: PlayerColor | null = PlayerColor.neither;
    messageCenter = 0;
    rotated = false;
    flipped = false;
    gameId = "";
    playAiFlag = false;
    forGoldFlag = false;
    PlayerColor = PlayerColor;
    lokalStake = 0;
    animatingStake = false;
    playAiQuestion = false;
    tutorial = false;
    editing = false;
    nextDoublingFactor = 1;
    introMuted = this.appStateService.user.getValue()?.muteIntro ?? false;
    
    gameDto: BoardGameDto | undefined;
    rollButtonVisible = false;
    sendVisible = false;
    undoVisible = false;
    dicesVisible = false;
    newVisible = false;
    exitVisible = true;
    resignVisible = false;
    rotateVisible = false;
    flipVisible = false;
    acceptDoublingVisible = false;
    requestDoublingVisible = false;
    requestHintVisible = false;
    inviteFriendVisible = false;
    
    dicesDto: DiceDto[] | undefined;
    
    gameStarted: boolean = false;
    isRoomSelected: boolean = false;
    hasRooms: boolean       = false;
    
    gamePlayers: any;
    startedHandle: any;
    
    constructor(
        @Inject( Actions ) private actions$: Actions,
        @Inject( NgbModal ) private ngbModal: NgbModal,
        @Inject( ChangeDetectorRef ) private changeDetector: ChangeDetectorRef,
        
        @Inject( AuthService ) private authService: AuthService,
        @Inject( BackgammonService ) private wsService: BackgammonService,
        @Inject( StatusMessageService ) private statusMessageService: StatusMessageService,
        @Inject( AppStateService ) private appStateService: AppStateService,
        @Inject( QueryParamsService ) private queryParamsService: QueryParamsService,
        @Inject( SoundService ) private sound: SoundService,
        @Inject( EditorService ) private editService: EditorService,
        @Inject( TutorialService ) private tutorialService: TutorialService,
        @Inject( CookieService ) private cookieService: CookieService,
        @Inject( GamePlayService ) private gamePlayService: GamePlayService,
    ) {
        const currentUrlparams = new URLSearchParams( window.location.search );
        let variant = currentUrlparams.get( 'variant' );
        if ( variant == null ) {
            variant = GameVariant.BACKGAMMON_NORMAL;
        }
        this.game   = variant;
        
        this.gameDto$ = this.appStateService.boardGame.observe();
        this.dices$ = this.appStateService.dices.observe();
        this.diceSubs = this.appStateService.dices.observe().subscribe( this.diceChanged.bind( this ) );
        this.playerColor$ = this.appStateService.myColor.observe();
        this.playerColor$.subscribe( this.gotPlayerColor.bind( this ) );
        
        this.gameSubs = this.appStateService.boardGame.observe().subscribe( this.gameChanged.bind( this ) );
        this.rolledSubs = this.appStateService.rolled.observe().subscribe( this.opponentRolled.bind( this ) );
        this.oponnetDoneSubs = this.appStateService.opponentDone.observe().subscribe( this.oponnentDone.bind( this ) );
      
        this.message$ = this.appStateService.statusMessage.observe();
        this.timeLeft$ = this.appStateService.moveTimer.observe();
        this.appStateService.moveTimer.observe().subscribe( this.timeTick.bind( this ) );
        
        this.user$ = this.appStateService.user.observe();
        this.tutorialStep$ = this.appStateService.tutorialStep.observe();
        this.gameString$ = this.appStateService.gameString.observe();
        
        this.user$.subscribe( ( user ) => {
            //alert( 'User: ' + user );
            if ( user ) this.introMuted = user.muteIntro;
        });
        
        // if game page is refreshed, restore user from login cookie
        if ( ! this.appStateService.user.getValue() ) {
            this.lobbyButtonsVisible = false;
            // this.lobbyButtonsVisibleChanged.emit( false );
            this.dicesVisible = true;
            
            this.authService.repair();
        }
        
        this.initFlags();
        
        if ( this.tutorial ) {
            // Waiting for everything else before starting makes Input data update components.
            setTimeout( () => {
                this.tutorialService.start();
            }, 1 );
        } else if ( ! this.editing && this.gameId.length ) {
            alert( `Game ID on Refresh Page.` );
            //this.wsService.connect( this.gameId, this.playAiFlag, this.forGoldFlag );
            this.playGame( this.gameId );
        }
        
        if ( this.editing ) {
            this.exitVisible = true;
            this.newVisible = false;
            this.sendVisible = false;
            this.dicesVisible = false;
            this.editService.setStartPosition();
        }
        
        // For some reason i could not use an observable for theme. Maybe i'll figure out why someday
        // service.connect might need to be in a setTimeout callback.
        this.themeName = this.appStateService.user.getValue()?.theme ?? 'dark';
    }
    
    ngOnInit(): void
    {
        this.authService.isLoggedIn().subscribe( ( isLoggedIn: boolean ) => {
            this.isLoggedIn = isLoggedIn;
            let auth        = this.authService.getAuth();
            
            if ( isLoggedIn && auth ) {
                this.statusMessageService.setNotGameStarted();
            }
        });
        
        this.gameDto$.subscribe( res => {
            this.gameDto = res;
            this.fireResize();
        });
    }
    
    ngAfterViewInit(): void
    {
        this.playAiQuestion = false;
        this.inviteFriendVisible = false;
        this.lokalStake = 0;
    
        if ( ! this.lobbyButtonsVisible && ! this.playAiFlag && ! this.editing ) {
            this.waitForOpponent();
        }
        this.fireResize();
    }
    
    ngOnDestroy(): void
    {
        this.gameSubs.unsubscribe();
        this.diceSubs.unsubscribe();
        this.rolledSubs.unsubscribe();
        this.oponnetDoneSubs.unsubscribe();
        clearTimeout( this.startedHandle );
        
        // this.appStateService.user.clearValue();
        this.appStateService.boardGame.clearValue();
        this.appStateService.myColor.clearValue();
        this.appStateService.dices.clearValue();
        this.appStateService.messages.clearValue();
        this.appStateService.moveTimer.clearValue();
        this.started = false;
        this.wsService.exitGame();
        this.sound.fadeIntro();
        
        
        // cookieService
        alert( 'Backgammon Container Destroyed !!!' );
    }
    
    ngOnChanges( changes: SimpleChanges ): void
    {
        for ( const propName in changes ) {
            const changedProp = changes[propName];
            
            switch ( propName ) {
                case 'isLoggedIn':
                    this.isLoggedIn = changedProp.currentValue;
                    break;
                case 'lobbyButtonsVisible':
                    this.lobbyButtonsVisible = changedProp.currentValue;
                    break;
                case 'introPlaying':
                    this.introPlaying = changedProp.currentValue;
                    break;
                case 'hasPlayer':
                    this.hasPlayer = changedProp.currentValue;
                    break;
            }
        }
    }
    
    private waitForOpponent()
    {
        this.sound.playPianoIntro();
        this.startedHandle = setTimeout( () => {
            if ( ! this.started && ! this.lobbyButtonsVisible ) {
                //alert( this.appStateService.user );
                if ( this.appStateService.user?.getValue() ) {
                    this.playAiQuestion = true;
                    this.inviteFriendVisible = true;
                } else {
                    this.appStateService.hideBusy();
                }
            }
        }, 11000 );
    }
    
    gotPlayerColor()
    {
        if ( this.appStateService.myColor.getValue() == PlayerColor.white ) {
            this.flipped = true;
        }
    }

    sendMoves(): void
    {
        this.wsService.sendMoves();
        this.rollButtonClicked = false;
        this.dicesVisible = false;
    }
    
    doMove( move: MoveDto ): void
    {
        if ( ! move.animate ) this.sound.playChecker();
        this.wsService.doMove( move );
        this.wsService.sendMove( move );
    }
    
    doEditMove( move: MoveDto ): void
    {
        this.editService.doMove( move );
        this.editService.updateGameString();
    }
    
    undoMove(): void
    {
        this.wsService.undoMove();
        this.wsService.sendUndo();
    }
    
    myTurn(): boolean
    {
        return this.appStateService.myTurn();
    }
    
    doublingRequested(): boolean
    {
        return this.appStateService.doublingRequested();
    }
    
    oponnentDone(): void
    {
        this.dicesVisible = false;
    }
    
    gameChanged( dto: BoardGameDto ): void
    {
        if ( this.editing ) {
            this.fireResize();
            return;
        }
        
        if ( ! this.started && dto ) {
            if ( dto.playState === GameState.playing ) {
                clearTimeout( this.startedHandle );
                this.started = true;
                this.playAiQuestion = false;
                this.inviteFriendVisible = false;
                this.isStarted.emit( true );
                this.lobbyButtonsVisibleChanged.emit( false );
            }
            
            if ( dto.isGoldGame ) this.sound.playCoin();
        }
        // console.log( dto?.id );
        // console.log( 'Debug GameDto: ', dto );
        // alert( this.lobbyButtonsVisible );
        
        this.setRollButtonVisible();
        this.setSendVisible();
        this.setUndoVisible();
        this.setResignVisible();
        this.setDoublingVisible( dto );
        this.diceColor = dto?.currentPlayer;
        this.fireResize();
        this.newVisible = dto?.playState === GameState.ended;
        /*  
        this.exitVisible =
            dto?.playState !== GameState.playing &&
            dto?.playState !== GameState.requestedDoubling;
        */
        this.nextDoublingFactor = dto?.goldMultiplier * 2;
        
        this.animateStake( dto );
    }
    
    animateStake( dto: BoardGameDto )
    {
        if ( dto && dto.isGoldGame && dto.stake !== this.lokalStake ) {
            this.animatingStake = true;
            const step = Math.ceil( ( dto.stake - this.lokalStake ) / 10 );
            setTimeout( () => {
                const handle = setInterval( () => {
                    this.lokalStake += step;
                    this.changeDetector.detectChanges();
                    
                    if (
                        ( step > 0 && this.lokalStake >= dto.stake ) ||
                        ( step < 0 && this.lokalStake <= dto.stake )
                    ) {
                        clearInterval( handle );
                        this.lokalStake = dto.stake;
                        this.animatingStake = false;
                    }
                }, 100 );
            }, 100 ); // Give time to show everything
        }
    }
    
    setDoublingVisible( gameDto: BoardGameDto )
    {
        if ( ! gameDto ) return;
        
        this.acceptDoublingVisible =
            gameDto.isGoldGame &&
            gameDto.playState === GameState.requestedDoubling &&
            this.myTurn();
            
        // Visible if it is a gold-game and if it is my turn to double.
        const turn = this.appStateService.myColor.getValue() !== gameDto.lastDoubler;
        const rightType = gameDto.isGoldGame;
        
        this.requestDoublingVisible =
            turn &&
            rightType &&
            this.myTurn() &&
            this.rollButtonVisible &&
            gameDto.isGoldGame &&
            this.hasFundsForDoubling( gameDto );
    }
    
    hasFundsForDoubling( gameDto: BoardGameDto ): boolean
    {
        if ( ! gameDto.players ) {
            return false;
        }
        
        if ( ! gameDto.stake ) {
            return false;
        }
        
        const blackGold = gameDto.players[PlayerColor.black].gold || 0;
        const whiteGold = gameDto.players[PlayerColor.white].gold || 0;
        const stake = gameDto.stake || 0;
        
        return blackGold >= stake / 2 && whiteGold >= stake / 2;
    }

    diceChanged( dto: DiceDto[] ): void
    {
        if ( window.NavigationType.isPageReload() ) {
            // alert( `Backgammon Container diceChanged: ${JSON.stringify( dto )}` );
            // console.log( `Backgammon Container diceChanged: ${JSON.stringify( dto )}` );
        }
        
        this.dicesDto = dto;
        this.setRollButtonVisible();
        this.setSendVisible();
        this.setUndoVisible();
        this.fireResize();
        
        const game = this.appStateService.boardGame.getValue();
        this.exitVisible = game?.playState !== GameState.playing && game?.playState !== GameState.requestedDoubling;
    }
    
    moveAnimFinished(): void
    {
        this.sound.playChecker();
        this.wsService.shiftMoveAnimationsQueue();
    }
    
    @HostListener( 'window:resize', ['$event'] )
    onResize(): void
    {
        //const _innerWidth   = window.innerWidth;
        const _innerWidth   = $( '#GameBoardContainer' ).width();
        //const _innerHeight   = window.innerHeight;
        const _innerHeight   = $( '#GameBoardContainer' ).height();
        
        //console.log( 'Window innerHeight', window.innerHeight );
        //console.log( 'Container innerHeight', $( '#GameBoardContainer' ).height() );
        
        this.width = Math.min( _innerWidth, 1024 );
        const span = this.messages?.nativeElement as Element;
        // console.log( span.getElementsByTagName( 'span' ) );
        const spanWidth = span.getElementsByTagName( 'span' )[0].clientWidth;
        // alert( spanWidth );
        
        this.messageCenter = this.width / 2 - spanWidth / 2;
        // alert( this.messageCenter );
        
        this.height = Math.min( _innerHeight - 40, this.width * 0.6 );
        
        const buttons = this.backgammonBoardButtons?.nativeElement as HTMLElement;
        const btnsOffset = 5; //Cheating. Could not get the height.
        if ( buttons ) {
            let buttonsTop  = this.height / 2 - btnsOffset;
            // My Workaround
            if ( $( 'canvas.game-board' ).hasClass( 'flipped' ) || $( 'canvas.game-board' ).hasClass( 'rotated' ) ) {
                buttonsTop  = buttonsTop - 10;
            }
            
            buttons.style.top = `${buttonsTop}px`;
            buttons.style.right = `${this.width * 0.11}px`;
        }
        
        const dices = this.dices?.nativeElement as HTMLElement;
        if ( dices ) {
            // let leftIndex = 20;
            let leftIndex = -40;
            
            // let rightIndex = 20;
            let rightIndex = 70;
            
            // Puts the dices on right side if its my turn.
            if ( this.myTurn() ) {
                dices.style.left = `${this.width / 2 + leftIndex}px`;
                dices.style.right = '';
            } else {
                dices.style.right = `${this.width / 2 + rightIndex}px`;
                dices.style.left = '';
                //alert( dices.style.right );
            }
            let dicesTop  = this.height / 2 - btnsOffset - 10;
            
            // My Workaround
            if ( $( 'canvas.game-board' ).hasClass( 'flipped' ) ) {
                dicesTop  = dicesTop - 15;
            }
            
            dices.style.top = `${dicesTop}px`;
        }
    }
    
    fireResize(): void
    {
        setTimeout( () => {
            this.onResize();
        }, 1);
    }
    
    rollButtonClick(): void
    {
        // alert( 'rollButtonClick()' );
        this.wsService.sendRolled();
        this.rollButtonClicked = true;
        this.setRollButtonVisible();
        this.dicesVisible = true;
    
        this.sound.playDice();
    
        this.setSendVisible();
        this.fireResize();
        this.requestDoublingVisible = false;
        
        const gme = this.appStateService.boardGame.getValue();
        if( ! gme.validMoves || gme.validMoves.length === 0 ) {
            this.statusMessageService.setBlockedMessage();
        }
        this.changeDetector.detectChanges();
    }
    
    opponentRolled(): void
    {
        this.dicesVisible = true;
        this.sound.playDice();
        //alert( 'opponentRolled' );
    }
    
    setRollButtonVisible(): void
    {
        if ( ! this.myTurn() || this.doublingRequested() ) {
            this.rollButtonVisible = false;
            return;
        }
        
        this.rollButtonVisible = ! this.rollButtonClicked;
    }
    
    setSendVisible(): void
    {
        if ( ! this.myTurn() || ! this.rollButtonClicked || this.doublingRequested() ) {
            this.sendVisible = false;
            return;
        }
        
        const game = this.appStateService.boardGame.getValue();
        this.sendVisible = ! game || game.validMoves.length == 0;
    }
    
    setUndoVisible(): void
    {
        if ( ! this.myTurn() || this.doublingRequested() ) {
            this.undoVisible = false;
            return;
        }
        
        const dices = this.appStateService.dices.getValue();
        this.undoVisible = dices && dices.filter( ( d ) => d.used ).length > 0;
    }
    
    setResignVisible(): void
    {
        if ( ! this.myTurn() || this.doublingRequested() ) {
            this.resignVisible = false;
            this.rotateVisible = false;
            this.flipVisible = false;
            
            return;
        }
        
        this.resignVisible = true;
        this.rotateVisible = true;
        this.flipVisible = true;
    }
    
    resignGame(): void
    {
        this.wsService.resignGame();
    }
    
    newGame(): void
    {
        this.newVisible = false;
        this.started = false;
        this.rollButtonClicked = false;
        
        this.wsService.resetGame();
        this.wsService.connect( '', this.playAiFlag, this.forGoldFlag );
        this.waitForOpponent();
    }
    
    exitGame(): void
    {
        clearTimeout( this.startedHandle );
        this.wsService.exitGame();
        this.appStateService.hideBusy();
        
        this.gamePlayService.exitBoardGame();
        
        this.playAiQuestion = false;
        this.inviteFriendVisible = false;
        this.dicesVisible = false;
        this.rollButtonVisible = false;
        this.acceptDoublingVisible = false;
        this.sendVisible = false;
        this.undoVisible = false;
        
        this.lobbyButtonsVisibleChanged.emit( true );
        this.isStarted.emit( false );
        this.isPlayAi.emit( false );
    }
    
    requestDoubling(): void
    {
        this.requestDoublingVisible = false;
        this.wsService.requestDoubling();
    }
    
    requestHint(): void
    {
        this.requestHintVisible = false;
        this.wsService.requestHint();
    }
    
    acceptDoubling(): void
    {
        this.acceptDoublingVisible = false;
        this.wsService.acceptDoubling();
    }
    
    getDoubling( color: PlayerColor ): Observable<number>
    {
        return this.gameDto$.pipe(
            map( ( game ) => {
                return game?.lastDoubler === color ? game?.goldMultiplier : 0;
            })
        );
    }

    async playAi()
    {
        // alert( 'Backgammon Play AI Clicked' );
        
        this.playAiQuestion = false;
        this.inviteFriendVisible = false;
        this.wsService.exitGame();
        
        while ( this.appStateService.myConnection.getValue().connected ) {
            await Helper.delay( 500 );
        }
        
        this.isPlayAi.emit( true );
        this.wsService.connect( '', true, this.forGoldFlag );
    }
    
    keepWaiting(): void
    {
        this.sound.playBlues();
        this.playAiQuestion = false;
        this.inviteFriendVisible = false;
    }
    
    openRequirementsDialog(): void
    {
        const modalRef = this.ngbModal.open( RequirementsDialogComponent );
        
        modalRef.componentInstance.isLoggedIn   = this.isLoggedIn;
        modalRef.componentInstance.hasPlayer    = this.hasPlayer;
        
        modalRef.componentInstance.closeModal.subscribe( () => {
            // https://stackoverflow.com/questions/19743299/what-is-the-difference-between-dismiss-a-modal-and-close-a-modal-in-angular
            modalRef.dismiss();
        });
    }
    
    inviteFriend(): void
    {
        const modalRef = this.ngbModal.open( CreateInviteGameDialogComponent );
        
        modalRef.componentInstance.closeModal.subscribe( () => {
            // https://stackoverflow.com/questions/19743299/what-is-the-difference-between-dismiss-a-modal-and-close-a-modal-in-angular
            modalRef.dismiss();
        });
        
        modalRef.componentInstance.onPlayGame.subscribe( ( gameId: string ) => {
            modalRef.close();
            
            this.playGame( gameId );
        });
    }
    
    acceptInvite( inviteId: string ): void
    {
        this.wsService.acceptInvite( inviteId );
        
        this.wsService.resetGame();
        this.wsService.connect( inviteId, this.playAiFlag, this.forGoldFlag );
        this.waitForOpponent();
    }
    
    cancelInvite(): void
    {
        this.exitGame();
    }
    
    login(): void
    {
        const modalRef = this.ngbModal.open( UserLoginDialogComponent );
        
        modalRef.componentInstance.closeModal.subscribe( () => {
            // https://stackoverflow.com/questions/19743299/what-is-the-difference-between-dismiss-a-modal-and-close-a-modal-in-angular
            modalRef.dismiss();
        });
    }
    
    onFlipped(): void
    {
        this.flipped = ! this.flipped;
        // both flipped and rotated is not supported
        if ( this.flipped ) {
            this.rotated = false;
        }
    }
    
    onRotated(): void
    {
        this.rotated = ! this.rotated;
        // both flipped and rotated is not supported
        if ( this.rotated ) {
            this.flipped = false;
        }
    }
    
    timeTick( time: number )
    {
        if ( time < 30 && this.myTurn() ) {
            const game = this.appStateService.boardGame.getValue();
            if (
                game &&
                ! game.isGoldGame &&
                game.playState === GameState.playing &&
                ! this.rollButtonVisible &&
                ! this.undoVisible
            ) {
                this.requestHintVisible = true;
                return;
            }
        }
        this.requestHintVisible = false;
    }
    
    toggleMuted()
    {
        this.authService.toggleIntro();
    }
    
    playGame( gameId: string ): void
    {
        const auth = this.authService.getAuth();
        if ( ! auth ) {
            return;
        }
        
        // Add Backgamon User in Local Storage
        this.authService.signIn( this.authService.createUserDto( auth ), auth.apiToken );
        
        const game      = this.appStateService.boardGame.getValue();
        const myColor   = this.appStateService.myColor.getValue();
        //console.log( 'GameDto Object: ', game );
        
        if ( ! gameId.length ) {
            this.gamePlayService.startBoardGame( 'normal' );
        }
        
        this.initFlags();
        this.selectGameRoomSuccess();
        this.wsService.connect( gameId, this.playAiFlag, this.forGoldFlag );
        
        this.lobbyButtonsVisibleChanged.emit( false );
        this.isPlayAi.emit( this.playAiFlag );
        this.waitForOpponent();
        window.dispatchEvent( new Event( 'resize' ) );
        
        this.statusMessageService.setWaitingForConnect();
        this.exitVisible = true;
    }
    
    openGameRoomsTable( gameId: string ): void
    {
        let currentPlayer = this.authService.getPlayer();
        // alert( `Current Player From Auth Service: ${JSON.stringify( currentPlayer )}` );
        
        const modalRef = this.ngbModal.open( GameRoomsDialogComponent );
        modalRef.componentInstance.isLoggedIn = this.isLoggedIn;
        modalRef.componentInstance.currentPlayer = currentPlayer;
        
        modalRef.componentInstance.closeModal.subscribe( () => {
            // https://stackoverflow.com/questions/19743299/what-is-the-difference-between-dismiss-a-modal-and-close-a-modal-in-angular
            modalRef.dismiss();
        });
        /*  
        modalRef.componentInstance.onPlayGame.subscribe( ( gameId: string ) => {
            modalRef.close();
            
            this.playGame( gameId );
        });
        */
    }
    
    createGameRoom( gameId: string ): void
    {
        const modalRef = this.ngbModal.open( GameRoomCreateDialogComponent );
        
        modalRef.componentInstance.closeModal.subscribe( () => {
            // https://stackoverflow.com/questions/19743299/what-is-the-difference-between-dismiss-a-modal-and-close-a-modal-in-angular
            modalRef.dismiss();
        });
        /*  
        modalRef.componentInstance.onPlayGame.subscribe( ( gameId: string ) => {
            modalRef.close();
            
            this.playGame( gameId );
        });
        */
    }
    
    initFlags(): void
    {
        if ( this.queryParamsService.gameId.getValue() ) {
            this.gameId = this.queryParamsService.gameId.getValue();
            // alert( `Game ID: ${this.gameId}` );
        }
        
        this.playAiFlag = this.queryParamsService.playAi.getValue() === true;
        this.forGoldFlag = this.queryParamsService.forGold.getValue() === true;
        this.lokalStake = 0;
        this.tutorial = this.queryParamsService.tutorial.getValue() === true;
        this.editing = this.queryParamsService.editing.getValue() === true;
        
        if ( window.NavigationType.isPageReload() ) {
            // alert( `PlayAiFlag: ${this.playAiFlag}` );
        }
    }
    
    selectGameRoomSuccess(): void
    {
        this.newVisible = false;
        this.exitVisible = false;
        
        let gameCookie  = this.cookieService.get( Keys.gameIdKey );
        //alert( gameCookie );
        if ( gameCookie ) {
            let gameCookieDto   = JSON.parse( gameCookie ) as GameCookieDto;
            
            gameCookieDto.roomSelected = true;
            this.cookieService.set( Keys.gameIdKey, JSON.stringify( gameCookieDto ), 2 );
        }
        
        this.isRoomSelected = true;
    }
}
