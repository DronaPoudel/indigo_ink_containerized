<?php

Route::get('backend/development/seed', [
    'as' => 'backend.development.seed',
    'uses' => 'Ha5il\IndigoInk\Controllers\Development@seed',
]);

Route::get('backend/development/delete', [
    'as' => 'backend.development.delete',
    'uses' => 'Ha5il\IndigoInk\Controllers\Development@delete',
]);
