<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

//127.0.0.1:8000/api/skus?api_token=lcvUmnhh2E4l5GW7jHgRL2tfGjQx1XJ4MbmCkOmnzg3hkhaQ15RPEUh4ktfn


Route::middleware(['auth:api'])->group(function(){
       Route::get('skus', 'Api\SkusController@getSkus');
        });

// Route::get('skus', 'Api\SkusController@getSkus');


