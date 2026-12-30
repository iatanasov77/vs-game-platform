import { Injectable, Inject, OnDestroy } from '@angular/core';

import {
    fromEvent,
    merge,
    timer,
    Subscription,
    Observable,
    map
} from 'rxjs';
import { startWith, switchMap } from 'rxjs/operators';

import { HttpClient, HttpHeaders } from '@angular/common/http';
import { AuthService } from './auth.service';
import { AppConstants } from "../constants";
const { context } = require( '../context' );

/**
 * Manual: https://medium.com/@rajasaikiranvemula/%EF%B8%8F-%EF%B8%8F-detecting-user-inactivity-in-angular-using-rxjs-and-zone-js-4eda5cc79ea8
 */
@Injectable({
    providedIn: 'root'
})
export class UserActivityService
{
    private url: string;
    private activityEvents$: Observable<Event>;
    private lastActivity: number;
    private activitySub: Subscription | null = null;
    private idleSub: Subscription | null = null;
    private readonly defaultIdleTime = 60_000; // 1 minute
    
    constructor(
        @Inject( HttpClient ) private httpClient: HttpClient,
        @Inject( AuthService ) private authService: AuthService,
    ) {
        this.url = `${context.apiURL}`;
        
        this.activityEvents$ = merge(
            fromEvent( document, 'mousemove' ),
            fromEvent( document, 'keydown' ),
            fromEvent( document, 'scroll' ),
            fromEvent( document, 'click' )
        );
        
        this.lastActivity = Date.now();
    }
    
    getActivityEvents(): Observable<Event>
    {
        return this.activityEvents$;
    }
    
    getLastActivity(): number
    {
        return this.lastActivity;
    }
    
    // Start monitoring for inactivity
    startMonitoringIdleTime( onIdle: () => void, idleTimeMs: number = this.defaultIdleTime ): void
    {
        this.stopMonitoring(); // clean up if already monitoring
        const timer$ = this.activityEvents$.pipe(
            // triggers initial timer immediately
            startWith( null ),
            
            // reset timer on any activity
            switchMap( () => timer( idleTimeMs ) )
        );
        
        this.idleSub = timer$.subscribe( onIdle );
    }
    
    // Stop monitoring
    stopMonitoring(): void
    {
        // alert( '⚠️ Stop User Activity Monitoring' );
        
        this.activitySub?.unsubscribe();
        this.activitySub = null;
        
        this.idleSub?.unsubscribe();
        this.idleSub = null;
    }
    
    ngOnDestroy(): void
    {
        this.stopMonitoring();
    }
    
    userActivity(): void
    {
        this.lastActivity = Date.now();
    }
    
    updateUserActivity(): Observable<any>
    {
        const auth      = this.authService.getAuth();
        const apiToken  = auth ? auth.apiToken : '';
        const userId    = auth ? auth.id : 0;
        
        const url       = `${this.url}/update-user-activity`;
        const headers   = ( new HttpHeaders() ).set( "Authorization", "Bearer " + apiToken  );
        const now       = Math.floor( this.lastActivity / 1000 );
        
        return this.httpClient.post( url, {userId: userId, lastActivity: now}, {headers} ).pipe(
            map( ( response: any ) => this.mapUpdateUserActivityData( response ) )
        );
    }
    
    private mapUpdateUserActivityData( response: any )
    {
        // alert( `Map UpdateUserActivityData: ${JSON.stringify( response )}` );
        if ( response.status == AppConstants.RESPONSE_STATUS_OK ) {
            
        }
        
        return response.message;
    }
}