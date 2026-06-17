<?php

Route::group([
    'middleware' => ['web', 'auth'],
    'prefix' => \Helper::getSubdirectory(),
    'namespace' => 'Modules\Archive\Http\Controllers',
], function () {
    Route::post('/archive/toggle/{conversation}', 'ArchiveController@toggle')->name('archive.toggle');
    Route::post('/archive/bulk', 'ArchiveController@bulk')->name('archive.bulk');
});
