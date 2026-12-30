import { Component, OnInit, Inject, Input } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { AppStateService } from '../../../state/app-state.service';
import { GameService } from '../../../services/game.service'
import { EventSourceService } from '../../../services/event-source.service';

import { Store } from '@ngrx/store';
import { Actions, ofType } from '@ngrx/effects';
import { Observable, Subscription, map, merge } from 'rxjs';

import { GamePlayerDto } from '@vankosoft/game-platform';
import { IMercureAction } from '@vankosoft/game-platform';

import templateString from './game-players.component.html'
import cssString from './game-players.component.scss'

const { context } = require( '../../../context' );
declare var $: any;
declare global {
    interface Window {
        gamePlatformSettings: any
    }
}

@Component({
    standalone: false,
    selector: 'game-players',
    
    template: templateString || 'Template Not Loaded !!!',
    styles: [cssString || 'CSS Not Loaded !!!']
})
export class GamePlayersComponent implements OnInit
{
    players$: Observable<GamePlayerDto[]>;
    playerSubs: Subscription;
    
    showSpinner = true;
    players: GamePlayerDto[] | undefined;
    
    sseClient$: Observable<Event>;
    topicUri: string;
    
    constructor(
        @Inject( TranslateService ) private translate: TranslateService,
        @Inject( AppStateService ) private appStateService: AppStateService,
        @Inject( GameService ) private gameService: GameService,
        @Inject( EventSourceService ) private sseService: EventSourceService
    ) {
        // this.topicUri = `${context.backendURL}/${window.gamePlatformSettings.gameSlug}`;
        this.topicUri = `${context.apiURL}/players`;
        this.sseClient$ = this.sseService.createNgxSseClientStream( this.topicUri );
        
        this.players$ = this.appStateService.gamePlayers.observe();
        this.playerSubs = this.appStateService.gamePlayers.observe().subscribe( this.playerChanged.bind( this ) );
    }
    
    ngOnInit(): void
    {
        this.loadPlayers();
    }
    
    playerChanged( dto: GamePlayerDto[] ): void
    {
        // this.openDebugWindowDialog( `App State Rooms Changed: ${JSON.stringify( dto )}` );
        this.players  = dto;
    }
    
    loadPlayers(): void
    {
        this.gameService.loadPlayers().subscribe( ( players: GamePlayerDto[] ) => {
            // console.log( rooms );
            // alert( `Game Rooms: ${JSON.stringify( players )}` );
            
            this.showSpinner    = false;
            this.players        = players;
            this.appStateService.gamePlayers.setValue( players );
        });
    }
}
