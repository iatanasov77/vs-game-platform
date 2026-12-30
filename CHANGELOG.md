2.2.0	|	Release date: **30.12.2026**
============================================
* New Features:
  - Improve Debug SSE.
  - Create Updating User Activity.
  - Create Updating Mercure Connections on Games Side Bars.
  - some Changes in Backgammon Game Rules.
  - Fix Showing Points Left In Backgammon.
  - Fix Showing Backgamon Players on Board.
  - Trying to Fix if game page is refreshed, restore user from login cookie.
  - Fix Chat Service to Use Swoole Websocket when Configured.
  - Improve Styling of Chat Component.
  - Working on Chat Component.


2.1.1	|	Release date: **16.12.2026**
============================================
* New Features:
  - Add Game Lobby Buttons.
  - Remove OLD Component that Select Game Room.
  - Improve Create Game Room Dialog.
  - Try to Track Game On Destroy Event.
  - Create User Activity Tracking Service.
  - Create User Message Dialog.
  - Create Mercure Disconnect Action.
  - Create Mercure Subscriptions Page.
  - Create Application Monitoring.
  - Testing Application Monitoring.
  - Fix Login Page.
  - Fix HTTP Client For Mercure Publish.
  - Fix Application Logout.


2.1.0	|	Release date: **09.11.2026**
============================================
* New Features:
  - Create Join and Leave Actions For Game Lobbies.
  - Using GameRoomObjectTrait to Create Game Lobbies.
  - Remove GameRoomResponseTrait and Move GameRoomObjectTrait into Components.
  - Remove Native SSE Client.
  - Refactoring Using Mercure Service.
  - Move Mercure Actions DTO into NPM Package.
  - Create Game Teams in Mercure Manager on All Mercure Actions.
  - Prevent Removing Games From Debug Category on New Game Created.
  - Replace IGameRoom with GameRoomDto
  - Refactoring of Game Rooms Dialogs.
  - Create a Game Rooms Dialog.


2.0.3	|	Release date: **03.11.2026**
============================================
* New Features:
  - Create Test Mercure Publish with Backend Controller.
  - Improve Test SSE.
  - Add a Game Rooms Table into Test SSE Page.
  - Fix Frontend Components to use players Array.
  - Fix CardGameManger Trick Winner.
  - Fix Mercure Configs.
  - Create a Game Rooms Table Angular Argument.
  - Create Join and Leave Game Room in Test Mercure Page.
  - Refactoring of Angular Mercure Serice.
  - Some Improvements.
  - Use GameRoomResponseTrait in All API Controllers.


2.0.2	|	Release date: **27.10.2026**
============================================
* New Features:
  - Fix Game Factory
  - Move Instantiating DeferredCancellation in Vankosoft  Websocket Bundle
  - Remove a Composer Requirement.
  - Remove Some Frontend Services Alerts.
  - Fix Mercure HUB Config.
  - Some Refactoring of SSE Services.
  - Update to Angular 20
  - Improve Event Source Service.
  - Create Debug Window in Angular Application to Use when debugging large Strings.


2.0.1	|	Release date: **19.10.2026**
============================================
* New Features:
  - Move Ratchet Dpendency into Vankosoft Websocket Bundle.
  - Update Ratchet Websocket Server Handlers About Changes of Interface.
  - Refactoring of Debug Websocket Page.
  - Send Websocket Messages to Swoole Websocket Connections.
  - Test Swoole Websocket Client Close Action.
  - Move React and Amp into Websocket Bundle.


2.0.0	|	Release date: **12.10.2026**
============================================
* New Features:
  - Move Some Property of Websocket Handlers into Base Class.
  - Refactoring Websocket Urls.
  - Add a Game Container Flag 'inviteFriendVisible'
  - Add a GamePlatform Setting to Use Websocket Swoole Server.


1.2.5	|	Release date: **11.10.2026**
============================================
* New Features:
  - Remove Uneeded ZMQ Services.
  - Refactoring Doctrine Migrations.
  - Change Game Loby Buttons.
  - Create a Websocket Server with Swoole PHP Extension.
  - Move Websocket Components into Websocket Bundle.
  - Create a Test for Ratchet Websocket Services.
  - Improve Frontend Angular Services.


1.2.4	|	Release date: **01.10.2026**
============================================
* New Features:
  - Player Thumbnails in GameRooms Page.
  - Improve Game Rooms Page.
  - Add anOwner for Game Session and Improve Game Rooms Page.
  - Remove Leaved Rooms by Player on New Game Connected..
  - Refactoring of Games Managers.
  - Remove Leaved Rooms by Player on New Game Connected From Event Listener.
  - Add a Settings for Remove Leaved Rooms by Player.
  - Add into Game Rooms to Joining into Position.
  - Add Some Security Rules For Game Rooms Actions.


1.2.3	|	Release date: **27.09.2026**
============================================
* New Features:
  - Remove Entity Annotations.
  - Improve Exit Backgammon Game.
  - Change Game Sessions Entity as Multiplayer Lobby.
  - Add MessageBus argument into Game Managers.
  - Add Mercure Message Handlers.
  - Try to Use 'ngx-sse-client'
  - Add a Page to Debug SSE.
  - Add Debug SSE Page.
  - Trying use Mercure Hub.
  - Add Mercure HUB Url Into Angular Application Context.
  - Create Many Mercure Components.
  - Improve Debug SSE Page.
  - Update Mercure Configs.
  - Create a Page for Game Rooms in Frontend.
  - Improve Page for Game Rooms in Frontend.


1.2.2	|	Release date: **14.09.2026**
============================================
* New Features:
  - Some Code Cleaning.
  - Fix Game Managers When Create DB Game.
  - Improve Contract Bridge Bidding.
  - Add Card Game TeamMate into State.
  - Card Game Board Rotate Current User.
  - Create a Sore Manager for Contract Bridge.
  - Improve Contract Bridge Bidding and Scoring.
  - Create a Contract Bridge Statistics Component.
  - Some Improvements.
  - Fix GameRooms Side Bar Component.
  - Improve Backgamon Dices Styling.


1.2.1	|	Release date: **09.09.2026**
============================================
* New Features:
  - Begin Svara Game Manager.
  - Creating Svara Game AI Engine and Improve Svara Game Manager.
  - Add Svara Game Cards into Deck.
  - Many Fixes and Improvements on Svara Card Game.
  - Add a Clear Game Rooms Button.
  - Svara Game is Ready for Build Hazard Auction.
  - Update Dev Database to Maria DB.
  - Workaround on some CreateDbGame Exception.
  - Remove Some NGRX Store Actions.
  - Remove All NGRX Game Store Actions.
  - Remove Some NGRX Auth Store Actions.


1.2.0	|	Release date: **02.09.2026**
============================================
* New Features:
  - Create a Game Platform Setting for Auto Open Card Game Auction Dialog.
  - Use GamePlatform Setting AutoOpen CardGameAuctionDialog.
  - Improve Conract Bridge Auction Dialog Disabled Bid Values.
  - Improve Contract Bridge Bidding.


1.1.4	|	Release date: **01.09.2026**
============================================
* New Features:
  - Improve Contract Bridge Playing.
  - Move I18n and Game Sounds Assets into NPM Package.
  - Update to Symfony 7 and Vankosoft Library 1.  - More Updates to New Versions of Required Dependencies.
  - Improve Contract Bridge AI Engine.
  - Debug and improve Contract Bridge Bidding.
  - Improve Backgamon Board.
  - Rotating and Flipping Card Game Board.
  - Improve Contract Bridge Bidding.
  - Improe Contract Bridge Auction Dialog.
  - Create My Player Cards Component.
  - Ass a Button to Open Card Game Auction Dialog.
  - Create a Clock Rounding a Card Game Players.


1.1.3	|	Release date: **27.08.2026**
============================================
* New Features:
  - Some Improvements on Card Game Services.
  - Some Improvements of Card Game Contract View.
  - Set Contract Bridge Bid Value on Game Contract.
  - Set LastBid Flag on CardGame and OponentBid to Know Card Game Container omponent to Not Open Bidding Dialog.
  - Playing Cards in Contract Bridge Game.
  - Fix Bridge Belote Game about changes for Contract Bridge Game.
  - Face Up Dummy Player Cards on Contract Bridge Game.
  - Try to Add GamePlatform Setting but should be made of the new version of Vankosoft Library.
  - Improve Contract Bridge Game Playing After Dummy Faceup your Cards.
  - Fix a Typo in a Namespace.
  - Refactoring of Card Game AI Strategigies.


1.1.2	|	Release date: **22.08.2026**
============================================
* New Features:
  - Some Fixes on Update Composer Requirements.
  - Add an Abstract Library for building and managing Contract Bridge Games.
  - Improve CardGameBoard about games diferrent of Brifge Belote.
  - Create Contract Bridge Auction Dialog.
  - Some Changes on BidDto Interface.
  - Improve Contract Bridge Auction Dialog.
  - Create GarakGame for Contract Bridge Card Game.
  - On Card Game Bidding Open Contract Bridge Auction Dialog Authomaticaly.
  - Some Refactoring.
  - More Refactoring.


1.1.1	|	Release date: **16.08.2026**
============================================
* New Features:
  - Create Different Frontend Types for BridgebeloteCardType and ContractBridgeCardType.
  - Use GamePlatform NPM Package.
  - Refactoring of Game Buttons Styles.
  - Move A Lot of Components into GamePlatform Frontend Package.


1.1.0	|	Release date: **17.12.2025**
============================================
* Bug-Fixes and Improvements:
  - Check for Possible Moves in Chess Game Under Check Mate.
  - Improve Configuration of Monolog Bundle.
  - Fix Chess Engine Make Move When Generated BestMove is Invalid.
  - Remove Some Uneeded Logs.
  - Improve BridgeBelote Contract Component.
  - Some Fix on PlayCard in BridgeBelote Game.
  - Fix CardDto.


1.0.3	|	Release date: **08.12.2025**
============================================
* Bug-Fixes and Improvements:
  - Enable Chess Pieces only for My Player.
  - Chess Game Ended on CheckMate.
  - Litle Fix in Chess Rules.
  - Fix Playing With Real Player.


1.0.2	|	Release date: **07.12.2025**
============================================
* Bug-Fixes:
  - Fix Game Controllers.


1.0.1	|	Release date: **28.11.2025**
============================================
* New Features and Improvements:
  - Update PHP Version in Jenkins File.
  - Dont show game status in dev environement.
  - Add Chess Game Login Dialog.
  - Show Game Chat Only if Game is Started and Not Played with AI.
  - Prepare Contract Bridge and Svara Games to Create Boards.
  - Refactoring CardGame Rules to Have Different rules for BrifgeBelote and ContractBridge.
  - Refacoring Card Game Rules to Support Contract Bridge Deck and Cards.
  - Dealing and Show Dealed Cards in Contract Bridge Game.


1.0.0	|	Release date: **26.11.2025**
============================================
* New Features:
  - Add Game Status in Game Entity.


0.18.1	|	Release date: **25.11.2025**
============================================
* Bug-Fixes and Improvements:
  - Fix Chess Board Generate Pawn Moves.
  - Debug Chess Game Generate Moves for AI Engine.
  - Improve Chess Game Rules.
  - Improve ChessMoveDto Actions with some More Properties.
  - Fix Chess Game Status Messages.
  - Improve Chess Game AI GetBestMove .
  - Make to Can Undo a Move in Chess Game.
  - Fix Resign Game for Board Games.


0.18.0	|	Release date: **22.11.2025**
============================================
* New Features:
  - Create Playing a New Card Game in Same Gession after a Game is Ended.
  - Prepare Chess Game Manager.
  - Refactoring of Backgammon Game Rules.
  - Start the Chess Game.
  - Sending and Recieving Chess Moves From Websocket.
  - Update Chess Game Rules and AI Engine.
  - Update Chess Move Action From Oponent.
  - Switch Game Players Chess Game Move.


0.17.3	|	Release date: **14.11.2025**
============================================
* Bug-Fixes and Improvements:
  - Improve Showing Status Messages in Bridge Belote Game.
  - Fix Bridge Belote Scoring.
  - Fix Bridge Belote Engine to Get Bids.
  - Fix Showing the Ride Valid Bid Icons.
  - Prepare Bridge Belote Card Game to Have Announces.
  - Improve Showing Card Game Contract.
  - Showing Announces on Front-End.
  - Fix and Improve Bridge Belote Score.
  - Ended a Bridge Belote Game.


0.17.2	|	Release date: **06.11.2025**
============================================
* Bug-Fixes and Improvements:
  - Sort CardGame Player Cards.
  - Fix BridgeBelote Engine PlayCard() Method.
  - Fix Geting CardGame Valid Cards on tne End of Trick.
  - Fix Playing the Card Game Round.
  - Litle Refactoring
  - Improve Breadcrumb.
  - More Fixes Playing the Card Game Round.
  - Rounding Card Game Players in Round.
  - More Fixes.
  - Add a Wait Time Before Send TrickEndedActionDto .
  - Fix Playing Cards in Next Rounds.
  - Improve Card Game Scoring.
  - Improve Styling of Card Game Messages.
  - Improve Card Game Status Messages.


0.17.1	|	Release date: **28.10.2025**
============================================
* New Features:
  - Ending and Starting Card Game Round.
  - Improve Card Game AI Bidding.
  - Remove Card Game Scoring From TrickendedAction.
  - Ending BridgeBelote Round.
* Bug-Fixes:
  - Fix AI Engine that Play Wrong Cards.
  - Fix Card Game Playing a Round.


0.17.0	|	Release date: **16.10.2025**
============================================
* New Features:
  - Create Drawing Card Game  Pile.
  - Prepare CardGame TricksManager .
  - Playing a Trick with AI Engine.
  - Refactoring of CardGame Tricks Management.
  - Ending a CardGame Trick.
  - Start Playing All of the Round of Card Game.


0.16.5	|	Release date: **09.10.2025**
============================================
* New Features, Fixes and Improvements:
  - Create Bridge Belote AI Engine.
  - Fix Bridge Belote AI Engine Bidding.
  - Add Some Debugging Flags in GamePlatformSettings.
  - Display Player Bids on Bridge Belote Board.
  - Add Card Game Sonds to Sound Service and a Dialog to Debug Game Sounds.
  - Improving Game Managers.
  - Fix Playing Backgamon with Invited User.
  - Improve Bridge Belote Bidding Actions.
  - Finishing Bridge Belote Bidding Phase.
  - Improve Card Game Board Drawing and add Card Areas to can Click and Drag Cards.


0.16.4	|	Release date: **26.09.2025**
============================================
* New Features and Improvements:
  - Improve Drawing CardGame Board as a Canvas.
  - Add New Websocket Actions to the Card Games.
  - Refactoring of CardGame Rules.
  - Remove Test Card Game.


0.16.3	|	Release date: **17.09.2025**
============================================
* New Features and Improvements:
  - Improve CardGame Manager.
  - Remove BridgeBeloteProvider .
  - Create a BoardActions BridgeBeloteAnnounceComponent .
  - Change GameStart Component with BoardButtons Component in BridgeBeloteGame .
  - Draw CardGame Board as a Canvas.


0.16.2	|	Release date: **04.09.2025**
============================================
* New Features:
  - Litle Refactoring of BridgeBelote Game Rules and Manager.
  - Add BridgeBelote CardGame Rules in Backend.
  - Create a Test Card Game That Always to Use Old GardGame Board.
  - Create a BridgeBeloteBoardComponent that draw Card Table in a Canvas Element.


0.16.1	|	Release date: **28.08.2025**
============================================
* New Features:
  - Change Namespace of Vankosoft NPM Packages.
  - Big Refactoring of Game Components and Create Some Components Needed for Card Games.
  - Fix Start Bridge Belote for Playing with AI.
  - Prepare to Use Websocket Communication in Card Games.
  - Refactoring Frontend DTO Classes to Allow Creating of Card Games.
  - Prepare for Creating BridgeBelote CardGame Rules.
  - Create a Chess Container Component to Manage Chess Game.
  - Updating CardGame Rules.
  - Create Separate GameManager Classes for Games.


0.16.0	|	Release date: **20.08.2025**
============================================
* New Features:
  - Begin Creating Backgammon Tapa Variant.
  - Improve Creting Backgammon Variant Games.
  - Prepare Backgammon Game for Gulbara Variant.
  - Improve Backgammon Rules for Tapa Variant.
  - Backgammon Gulbara Variant Has No hitting.


0.15.6	|	Release date: **03.08.2025**
============================================
* Bug-Fixes:
  - Fix a Production Exception in Websocket Game Server.


0.15.5	|	Release date: **02.08.2025**
============================================
* New Features:
  - Update AdminPanel Theme Webpack Config About New Path Aliases.


0.15.4	|	Release date: **26.07.2025**
============================================
* New Features:
  - Create a QueryParamsService in Frontend to Store and Retrieve Query Params.
* Bug-Fixes and Improvements:
  - Improve Game Start Process.
  - Fix HintMovesActionDto and DoublingActionDto .
  - Fix DoublingAction .


0.15.3	|	Release date: **25.07.2025**
============================================
* Bug-Fixes and Improvements:
  - Improve Ending a Game.
  - Add a Feature to Remove a Game When Total Think Time Elapsed.
  - Fixing New Game Action
  - Make Start and Accept Invited Game.
  - Fixing and Improving Backgammon Board Styles for Flipped and Rotated Boards.
  - Some Fixes on Backgammon AI Engine When Generationg Moves.
  - Add More Fixes for Backgammon AI Engine and Fix Setting Opponent Winner.
  - Improve Status Message Styling and add Some Debug Logs For Game Moves and Points.
  - Fix Create and Accept Invite Games.


0.15.2	|	Release date: **19.07.2025**
============================================
* Bug-Fixes and Improvements:
  - Move Backgammon Menu and Invite Game Buttons into BoardButtonsComponent .
  - Fix Game Restore From Cookie.
  - Try to Create an Exit Game Action.
  - Fix and Improve Backgammon Board Actions.
  - Fix and Improve Generationg Engine Moves Sequences.
  - Make AI Engine Websocket Messages Async.
  - Fixing Ending a Game.


0.15.1	|	Release date: **15.07.2025**
============================================
* New Features:
  - Create an Angular Login Dialog.
* Bug-Fixes and Improvements:
  - Fix Calculating Game Player Points Left Value.
  - Fire Resize Event on Backgammon Lobby.
  - Improve Backgammon Variants.
  - Allow API Routes for Registered Users.


0.15.0	|	Release date: **10.07.2025**
============================================
* Bug-Fixes and Improvements:
  - Fix and Improve GameManager::DoMoves .
  - Improve Backgammon Board 'drawHomes' Method.
  - Improve GamePlayer Entity.
  - Many Fixes and Inprovements on Backgammon Game Playing.


0.14.3	|	Release date: **08.07.2025**
============================================
* Bug-Fixes and Improvements:
  - Fix Sending Moves by Black Player in Playing with AI.
  - Fixing Backgammon Engine.
  - Add More Fixes FOR Backgammon AI.
  - Refactoring of Initializing Backgammon AI.
  - Refactoring of All Backgammon Game CSS Styles.
  - Fix GamePlatform Theme CSS Styles.


0.14.2	|	Release date: **29.06.2025**
============================================
* New Features:
  - Update Readme File.


0.14.1	|	Release date: **28.06.2025**
============================================
* New Features:
  - Refactoring Angular Websocket Services.
  - Update Readme File.


0.14.0	|	Release date: **27.06.2025**
============================================
* New Features, Fixes and Improvements:
  - Add a fix and Some Improvements.
  - Start Debugging Backgammon AI Engine.
  - Refactoring of Backgammon Game Rules
  - Improve Backgammon Board Buttons.
  - Create a Helper Class for Some Heper Methods that Used in Game Rules.
  - Import zone-error ZoneJs Plugin For easier debugging in development mode.
  - Change Angular Translations from API Call to Json Files.


0.13.1	|	Release date: **14.06.2025**
============================================
* Bug-Fixes, Improvements and Refactoring:
  - Improve Jenkinsfile
  - Move AI Engines at Different Namespace.
  - Add another option for debugging GameManager .
  - Create Serializer Denormalizers for DTO Objects.
  - Create a Custom Logger for Games.
  - Fix Initializing Current Player on Game Creating.
  - Fix IsBearingOff Method of Game.
  - Improve Configuration of Game Logger.
  - Fixing Generate Moves on First Throw.
  - Refactoring of Backgammon Rules Classes.
  - Make Custom Serializer Denormalizers to works.


0.13.0	|	Release date: **10.06.2025**
============================================
* New Features:
  - Fix all Entities and Doctrine Configs about Doctrine ORM 3.0
  - Update to Vankosoft Core 1.13


0.12.4	|	Release date: **06.06.2025**
============================================
* New Features:
  - Improve Jenkinsfile .
  - Some Fixes on GameManager and Backgamon AiEngine.
  - Update Seome Composer Requirements.


0.12.3	|	Release date: **05.06.2025**
============================================
* Bug-Fixes and Improvements:
  - Make Adding Exception Trace in Websocket Server Logs Conditional.
  - Many Fixes on Backgammon Rules and DTO Classes to Achieve to Roll Dices.
  - Add Missing Method in GameManager .


0.12.2	|	Release date: **03.06.2025**
============================================
* Bug-Fixes:
  - Fix Websocket Servers.
  - Fix Monolog Configuration in API Application.


0.12.1	|	Release date: **03.06.2025**
============================================
* Bug-Fixes and Improvements:
  - Refactoring of Game Variants Components.
  - Improve Top of Application Layout.
  - Improve Board Games Message Component.
  - Fix Websocket Chat Server.
  - Fix GameManager When it Create and Start Games.
  - Fix Some Deprecations in Backgammon Rules Classes.
  - Create Games to Have Child Games (Variants)
  - Use Backgammon Game Variants in Websocket Game Service.
  - Fix Backgamon Game to Achieve Rolling Dices.
  - Add Some Buttons into Backgammon Board Buttons.
  - Improve Websocket Components to Add to Log Only in DEV Environement.


0.12.0	|	Release date: **01.06.2025**
============================================
* Bug-Fixes and Improvements:
  - Improve Logging of Websocket Communication.
  - Fixing GameManager::DoAction Method.
  - Hide Lobby Buttons on Play Game.
  - Set What to Show When is in Lobby of Backgammon.
  - Fix Display Backgamon Board Players.
  - Improve Backgammon Game CSS Styles.
  - Create Some More Improvements.


0.11.3	|	Release date: **27.05.2025**
============================================
* Bug-Fixes and Improvements:
  - Fix Many SASS Warnings.
  - Fix Display Play AI Question Dialog.


0.11.2	|	Release date: **25.05.2025**
============================================
* Bug-Fixes and Improvements:
  - Fix Jenkins file to create env files before to start phing build.
  - Fix ENV Files Api and Websocket Url's Vars.
  - Remove All Tests with Websockets.
  - Create Games to Use SSL Websockets.


0.11.1	|	Release date: **22.05.2025**
============================================
* New Features:
  - Create Binary Commands That Starts Websocket Servers for Production.


0.11.0	|	Release date: **21.05.2025**
============================================
* New Features:
  - Update Frontend WebPack Encore Version and Dependencies.
  - Update to VankoSoft Application 1.11
  - Remove All Tests with Thruway WAMP and ZMQ.
  - Add Catalog, Payment and Subscriptions Extensions.
  - Update to Vankosoft 1.12  Core and Extensions.


0.10.6	|	Release date: **07.11.2024**
============================================
* New Features and Improvements:
  - Refactoring of Backgammon Game Rules.
  - Start Backgammon Game From Invite a Friend Dialog.
  - Move Backgammon AI Classes into Rules Namespace.
  - Improve WebSocket Server and Client Services.
  - Refactoring of WebSocket Communication and Create StartGamePlay Actions.
  - Remove Old Theme From Docs.


0.10.5	|	Release date: **04.11.2024**
============================================
* Bug-Fixes and Improvements:
  - Move Backgammon Variants From Side Bar Component to Game Board Top Menu.
  - Fix Backgammon Dices Positioning and Styling.
  - Fixing Backend PlayerDto Class.
  - Resolving Players Avatars From Liip Imagine Cache in Angular Frontend.
  - Improve BoardPlayer Component Template.


0.10.4	|	Release date: **03.11.2024**
============================================
* New Features:
  - Create Different Backgammon Variants.
  - Hide Busy Spinner on Some Status Mesages.
  - Translate some Angular Status Mesages.
  - Select Game Room for Backgammon Game From Cookie.
  - Create a 'BoardPlayerComponent' to show at left of Backgammon GameBoard.
* Bug-Fixes and Improvements:
  - Fix Depend of FormsModule in GameDialogsModule.
  - Fix and Improve Backgammon Board.
  - Many Improvements.
  - Fix 'Invite a Friend' Dialog.
  - Fix Reconnecting from Cookie.
  - Fix BackGammon Board Canvas Size and Drawing.


0.10.3	|	Release date: **31.10.2024**
============================================
* New Features , Improvements and Refactoring:
  - Send Query Params to Backgammon Game.
  - Create a Separate Angular Component for Backgammon Board Buttons.
  - Add Tutorial Service for Backgammon Game.
  - Create a Game Chat Component.
  - Move Some Angular Components From GameBoards to SideBars Module.
  - Create GameDialogsModule and Move Angular Components that are dialogs to this Module.
  - Create Invite Angular Component.


0.10.2	|	Release date: **24.10.2024**
============================================
* New Features and Improvements:
  - Add Play AI Question Dialog.
  - Finishing WebSocket Comunication.
  - Many WebSocket Comunnication Improvements.
  - Add Sound Mute Component.


0.10.1	|	Release date: **13.10.2024**
============================================
* New Features , Fixes and Improvements:
  - Create WebsocketServerCommand .
  - Replace Voryx ThruwayBundle with Vankosoft Thruway Bundle.
  - Fix All Packages about Sylius Resource Bundle 1.12
  - Create a WebSocket Server for Games.
  - Add Websocket Game Url into service configs.
  - Refactoring Game Service and Try to Get Game Cookie on WebSocket Open.
  - Fix Game Sound Service to Find Sound Files.
  - Finalize Backend Backgamon Game Manager.


0.10.0	|	Release date: **08.10.2024**
============================================
* New Features:
  - Many Big Refactoring.
  - Use Thruway Bundle to Create a Wamp Client Command.
  - Create Separate Websocket Test Pages Fifferent From WAMP/ZMQ Test With Autobahn.
  - Create Test Websocket Chat.


0.9.7	|	Release date: **05.10.2024**
============================================
* New Features, Fixes and Omprovements:
  - Improve BoardButtonsComponent .
  - Create an Angular Component 'CreateGameRoomDialogComponent'.
  - Porting Backgammon Backend from C# Code.
  - Optimize Doctrine Migrations.
  - Create Test WebSocket.
  - Separate Websocket and ZMQ Socket Services.
  - Improve WebsocketClientFactory .
  - Fix Backgamon Backend Code.
  - Migrate to Wamp V2.
  - Improve Test Websocket.


0.9.6	|	Release date: **14.09.2024**
============================================
* New Features:
  - Connect Angular socket service to WebSocket Server.
  - Add a WebSocket Backend Client.
  - Add Facebook Login.
  - Add Google Login.
  - Styling Game Boards and Backgammon Board Buttons.
  - Create a Select Game Room Dialog.
  - Refactoring of Backgammon Game Container.


0.9.5	|	Release date: **10.09.2024**
============================================
* New Features and Improvements:
  - Separate GameBoards Components in Another Module.
  - Create a Base Angular Component to Extend from All Games.
  - Refactoring of Games Controllers.
  - Upgrade to Angular 17.
  - Replace Restangular with Http Client.
  - Create a Chess Board for Chess Game.
  - Fix GamePlay Mapping on StartGame Angular Service.
  - Update Frontent Packages.
  - Set AdminPanel Menu Icons on Custom Resources.
  - Create Game 'Svara'.
  - Create a Backgammon Board.
  - Refactoring All Games Templates.
  - Create a Container Component for Backgammon Game.


0.9.4	|	Release date: **05.09.2024**
============================================
* New Features and Improvements:
  - Create API Endpoint for Finish Game Action.
  - Improve Sidebar Components.
  - Initialize Bridge Belote Players from Server API.
  - Improve GamePlatform Frontend Library.
  - Create a GamePlatformSettings Resource and use it in Game Initialization.


0.9.3	|	Release date: **03.09.2024**
============================================
* New Features and Improvements:
  - Improve Game Sidebar Components.
  - Add isPlaying Status on GameRoom Entity.
  - Move Angular Game Interfces into GamePlatform Library.


0.9.2	|	Release date: **30.08.2024**
============================================
* New Features and Improvements:
  - Centering Loader Component in Component that is Used.
  - Create a GamePlay Entity for Game Sessions and a Game Rooms Component in frontend to Show Available Rooms.
  - Refactoring Typescript Game Interfaces.
  - Create a New NgRx Store Action for Select Cureent Game Room.
  - Create User Activity Listener.
  - Create Clear Innactive Players Command.
  - Initialize Game with GameRoom on Start New Game.
  - Refactoring of Angular Services.


0.9.1	|	Release date: **27.08.2024**
============================================
* New Features and Improvements:
  - Create Types for Game Provider.
  - Move Creation of Api Verification Signature in Vankosoft Application Bundle.
  - Use FlatIcons Lib For Announce Symbols.
  - Create a Game Player Component to List Players on Side of Game Board.
  - Create a MercureConnection Entity to Store Active Players.
  - Create a EventSource Service to Receive Mercure Hub Messages and Subscribe to It.
  - Load Player For Current User or Show Link to Create it If Not Exists.
  - Show Connected Players in Players Side Bar.
  - Remove 'connections' From App State.
  - Improve Login / Logout Listeners that publish on Mercure.


0.9.0	|	Release date: **22.08.2024**
============================================
* New Features and Improvements:
  - Add Using Mercure for Server-Sent Events.
  - Refactoring BridgeBelote Game Initialization.
  - Load Game on Start Application and Improve App Authentication.
  - Improve Game Announce Component.


0.8.4	|	Release date: **19.08.2024**
============================================
* Bug-Fixes and Improvements:
  - Refactoring of All NgRx Store Classes.
  - Angular Application Login By Signature is Done.
  - Improve Founf Theme Build Path.
  - Add a a Feature State Store for Game Reducers.
  - Rename GamePlatform Application Controllers Namespace.
  - Improve Login Forms.


0.8.3	|	Release date: **04.08.2024**
============================================
* New Features:
  - Create Login/Logout Angular Application on Symfony Login/Logout Actions.
  - Make User Registration.
  - Create a GameRoom Resource.
  - Create a GamePlayer Resource.
  - Use VankoSoft API Credentials from ENV Variables.
  - Add GameRoom and GamePlayer API Resources.
* Bug-Fixes and Improvements:
  - Improve API Configuration.
  - Fix All AdminPanel Forms.
  - Refactoring of Angular Components.


0.8.2	|	Release date: **01.08.2024**
============================================
* New Features and Improvements:
  - Move Card Game Table into Shared Modules.
  - Improve User Entity With API Verify Signature.
  - Remove Loading API Bundles in Main Application.
  - Improve WebPackEncore Configs.
  - Add an Application Games Controller.
  - Improve Application Menu Configs.
  - Add Translation Feature in Angular.
  - Fix Application DefaultController Routes.
  - Improve Static Pages.
  - Remove Authentication Modules From Angular Application.
  - Translate All Strings in Angular Application.


0.8.1	|	Release date: **28.07.2024**
============================================
* New Features:
  - Add A Velzon Theme for Game Platform Application.
  - Load AdminPanel Assets From VelzonTheme Build.
* Bug-Fixes and Improvements:
  - Improve AdminPanel GameForm .
  - Fix Assets Path in SPA Theme.


0.8.0	|	Release date: **27.07.2024**
============================================
* New Features and Improvements:
  - Litle Improvements.
  - Imrove and RefactoringTheme.
  - Improve Footer.
  - Create New SPA Theme.
  - Move Admin Panel Custom Entries into AdminPanelVelzon Theme.
* Bug-Fixes:
  - Fix GameController.


0.7.2	|	Release date: **08.06.2024**
============================================
* Bug-Fixes:
  - Fix Doctrine Migrations For Production Server.


0.7.1	|	Release date: **08.06.2024**
============================================
* New Features and Improvements:
  - Update Deployment Scripts.


0.7.0	|	Release date: **08.06.2024**
============================================
* New Features:
* Bug-Fixes:
* Commits:


0.7.0	|	Release date: **08.06.2024**
============================================
* New Features:
  - Use Login By Signature in Games When is Needed.
  - Use Login By Signed Url in Angular Applications.
  - Add an AppConstants Class in Angular Application.
  - Add to AdminPanel Twig Globals.
  - Display Application Links into AdminPanel Side Menu.
  - Add Player Borders in Card Table Only in Developement Builds.
  - Render Login Form Modal Only If User is Not Logged In.
  - Add to .gitignore
  - Improve Phing Build Config.
  - Improve Doctrine Config for Production Environement.
  - Update Application Required Packages About New Versions of VankoSoft Bundles.
  - Separate API into Different Application.
  - Add Some Developement Routes.
  - Create an API Route to get User Signature.
  - Improve Bridge Belote Component View.
  - Refactoring of Game Controllers.
  - Improve Security Configs and GamePlatform Angular Context.


0.6.5	|	Release date: **18.05.2023**
============================================
* New Features:
  - Update Vankosoft Api Bundle.
  - Add API Docs Assets.


0.6.4	|	Release date: **17.05.2023**
============================================
* Bug-Fixes and Improvements:
  - Update Package @types/node
  - Fix Frontend Library Types.
  - Fix Typescript Warnings.


0.6.3	|	Release date: **17.05.2023**
============================================
* New Features and Improvements:
  - Update Jenkinsfile
  - Game BridgeBelote Add Kontra Announces.
  - Add RXJS Store and Api Services.
  - Rafactoring of Application Theme Assets
  - Create an Authentication Module in Application Theme Scripts.
  - Add Config For Lexic JWT Authentication Bundle.
  - Add Config For JWT Refresh Token.
* Bug-Fixes:
  - Fix Open Every Game as Different Angular Application.
  - Angular Inject Auth Service.
  - Fix Angular Dependencie Injection.


0.6.2	|	Release date: **03.05.2023**
============================================
* Bug-Fixes and Improvements:
  - Add Compression Plugin for Webpack Encore..
  - Remove Compression Plugin for Webpack Encore.
  - Improve tsconfig
  - Update Frontend Packages.


0.6.1	|	Release date: **26.04.2023**
============================================
* New Features:
  - Copy Cards Images From library to public Shared Assets Dir.
  - Remove Bootstrap 4 Twgig Form Theme.
  - Remove Assets includes Folder From Themes.
  - Update Frontend Packages.
  - Remove Sensio Extra Bundle.


0.6.0	|	Release date: **22.01.2023**
============================================
* New Features:
  - Add Missing AdminPanel Translation.
  - Add Angular Dependencies.
  - Add Cookie Consent.
  - Add AngularCompiler into Webpack Config In AngularJs Theme.
  - Create Angular Application For AngularJs Theme.
  - Refactoring Angular Application.
  - Display Player Annonces.
  - Create a GamePlayersIterator
  - Test BeloteCardGame Events.


0.5.0	|	Release date: **08.01.2023**
============================================
* New Features:
  - Upgrade to Symfony 6 adn PHP 8
  - Load AdminPanel Assets From Vankosoft ApplicationBundle.
  -  Add an AngularJs Theme.
  - Add Admin Panel Custom Entries and Custom Pages.
* Bug-Fixes:
  - Fix a Doctrine Migration.


0.4.0	|	Release date: **27.11.2022**
============================================
* New Features:
  - Add ApiBundle.
* Bug-Fixes:
  - Fix security config.


0.3.0	|	Release date: **27.11.2022**
============================================
* New Features and Improvements:
  - Improvement
  - Player Announce Handler.
  - Improve Player Announce Handler.
  - Add JWT API Authentication into AdminPanel.
  - Prepare For Deployment.


0.2.0	|	Release date: **25.10.2022**
============================================
* New Features:
  - Separate Styles for Bridge Belote Game.
  - Separate CSS Styles for Card Games.
  - Add Delays For Announces.
  - Add Game URL Field in Game Entity.
  - Add Game Start Event and Use It.

* Bug-Fixes:
  - Fix Styling of CardGame Board.
  - Fix Player Click Handler.

* Remove Game Applications:
  - Move CardGame Applications to GamePlatform Application.
  - Fix Bottom Cards Position.
  - Improve Games Controllers.
  - Fix Game Layout Template.


0.1.0	|	Release date: **24.10.2022**
============================================
* New Features and Improvements:
  - Improve Card Game Board.
  - Allow Deployment of file VERSION.
  - Create Base JS Classes For a CardGame Algorithms.
  - Many Work For Beleote Card Game.
  - Create Bridge Belote as React Application.
  - Multiple Improvements.
  - Create Custom Event for Announce.
* Bug-Fixes:
  - Fix Admin Panel Resource Template.
  - Fix Announce Id.


0.0.1	|	Release date: **18.10.2022**
============================================
* New Features:
  - Initial First Version.


