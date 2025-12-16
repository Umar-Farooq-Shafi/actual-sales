<?php

use App\Http\Controllers\JobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/validate-abn', [JobController::class, 'validateAbn']);

Route::post('/fake-partner', function (Request $request) {
    $mode = $request->query('mode', 'ok');

    if ($mode === 'empty') {
        return response()->noContent();
    }

    if ($mode === 'dup') {
        return response()->json([
            'result' => [
                'status' => 'duplicate',
            ],
        ]);
    }

    return response()->json([
        'result' => [
            'status' => 'accepted',
            'token' => 'abc-123-XYZ',
        ],
    ]);
});
