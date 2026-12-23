<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Expected business-rule errors. The message is shown to the user. */
class BusinessException extends Exception
{
    public function __construct(string $message, protected int $status = 422)
    {
        parent::__construct($message);
    }

    public function render(Request $request): Response
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['message' => $this->getMessage()], $this->status);
        }

        // back() on a GET request can cause a redirect loop
        if ($request->isMethod('GET')) {
            return response()->view('errors.business', ['message' => $this->getMessage()], $this->status);
        }

        return back()
            ->withInput($request->except(['password', 'password_confirmation', 'current_password']))
            ->withErrors(['business' => $this->getMessage()]);
    }
}
