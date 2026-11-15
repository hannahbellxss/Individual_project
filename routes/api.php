<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Temporary test route — remove after testing.
Route::get('/ping', function () {
    return (new class {
        use \App\Traits\ApiResponses;

        public function run()
        {
            return $this->ok('API is working');
        }
    })->run();
});