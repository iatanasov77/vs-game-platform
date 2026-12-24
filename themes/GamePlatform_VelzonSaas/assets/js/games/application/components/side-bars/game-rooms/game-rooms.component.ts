import { Component, OnInit, Inject, Input } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { AppStateService } from '../../../state/app-state.service';
import { GameService } from '../../../services/game.service';
import { EventSourceService } from '../../../services/event-source.service';

import { Store } from '@ngrx/store';
import { Actions, ofType } from '@ngrx/effects';
import { map, merge, Observable, Subscription } from 'rxjs';

import { GameRoomDto } from '@vankosoft/game-platform';

import templateString from './game-rooms.component.html';
import cssString from './game-rooms.component.scss';

const { context } = require( '../../../context' );
declare var $: any;
declare global {
    interface Window {
        gamePlatformSettings: any
    }
}

@Component({
    standalone: false,
    selector: 'game-rooms',
    
    template: templateString || 'Template Not Loaded !!!',
    styles: [cssString || 'CSS Not Loaded !!!']
})
export class GameRoomsComponent implements OnInit
{
    rooms$: Observable<GameRoomDto[]>;
    roomSubs: Subscription;
    
    showSpinner = true;
    gameRooms: GameRoomDto[] | undefined;
    
    sseClient$: Observable<Event>;
    topicUri: string;
    
    constructor(
        @Inject( TranslateService ) private translate: TranslateService,
        @Inject( AppStateService ) private appStateService: AppStateService,
        @Inject( GameService ) private gameService: GameService,
        @Inject( EventSourceService ) private sseService: EventSourceService
    ) {
        this.topicUri = `${context.backendURL}/${window.gamePlatformSettings.gameSlug}`;
        this.sseClient$ = this.sseService.createNgxSseClientStream( this.topicUri );
        
        this.rooms$ = this.appStateService.gameRooms.observe();
        this.roomSubs = this.appStateService.gameRooms.observe().subscribe( this.roomChanged.bind( this ) );
    }
    
    ngOnInit(): void
    {
        this.loadGameRooms();
    }
    
    roomChanged( dto: GameRoomDto[] ): void
    {
        // this.openDebugWindowDialog( `App State Rooms Changed: ${JSON.stringify( dto )}` );
        this.gameRooms  = dto;
    }
    
    loadGameRooms(): void
    {
        const gameSlug: string =  window.gamePlatformSettings.gameSlug;
        
        this.gameService.loadGameSessions( gameSlug ).subscribe( ( rooms: GameRoomDto[] ) => {
            // console.log( rooms );
            // alert( `Game Rooms: ${JSON.stringify( rooms )}` );
            
            this.showSpinner    = false;
            this.gameRooms      = rooms;
            this.appStateService.gameRooms.setValue( rooms );
        });
    }
}