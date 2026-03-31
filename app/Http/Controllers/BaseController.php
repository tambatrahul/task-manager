<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class BaseController 
{
    protected function redirectSuccess(
        string $route,
        array $parameters = [],
        string $message = 'Operation completed successfully.'
    ): RedirectResponse {
        return redirect()
            ->route($route, $parameters)
            ->with('success', $message);
    }
}