<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GameController extends Controller
{
    public function index(){
        $requestGames=Http::get('https://nodegamebe.onrender.com/api/games');
        $responseGames=json_decode($requestGames->body());
        $games= $responseGames->results;
        $requestGenres=Http::get('https://nodegamebe.onrender.com/api/genres');
        $responseGenres=json_decode($requestGenres->body());
        $genres= $responseGenres->results;
        return view('welcome',compact('games','genres'));
    }
    public function show($gameId){
        $requestDetail=Http::get('https://nodegamebe.onrender.com/api/games/'.$gameId);
        $responseDetail=json_decode($requestDetail->body());
        $game= $responseDetail;
        return view('components.games.detail-game',compact('game'));
    }
       
        
        
      
}
