<?php

use Leaf\Inertia;

/*
|--------------------------------------------------------------------------
| Worker mode (Eien, FrankenPHP worker mode)
|--------------------------------------------------------------------------
|
| Shared props and history flags are static, so in a worker they outlive
| the request. resetRequestState() is what Leaf calls before each request:
| the first call remembers how boot left things, later calls restore it.
|
*/

test('props shared during a request do not reach the next one, boot-time props stay', function () {
    Inertia::flushShared();

    // boot
    Inertia::share('appName', 'Demo');

    // first request arrives
    Inertia::resetRequestState();
    Inertia::share('visitor', ['name' => 'Ada']);
    Inertia::clearHistory();
    Inertia::setOmittedProps(['session']);

    $page = renderPage('Dashboard');

    expect($page['clearHistory'])->toBeTrue();
    expect($page['props']['visitor'])->toBe(['name' => 'Ada']);

    // second request arrives
    Inertia::resetRequestState();

    $page = renderPage('Dashboard');

    expect($page['clearHistory'])->toBeFalse();
    expect($page['props'])->not->toHaveKey('visitor');
    expect($page['props']['appName'])->toBe('Demo');

    Inertia::flushShared();
});
