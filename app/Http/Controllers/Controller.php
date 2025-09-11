<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    protected function redirectBackWithError(string $error): RedirectResponse
    {
        return back()->withInput()->withErrors($error);
    }

    protected function redirectToViewWithSuccess(string $viewRoute, string $successMessage): RedirectResponse
    {
        return redirect()->route($viewRoute)->with('success', $successMessage);
    }
}
