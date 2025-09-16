<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Les exceptions à ne pas enregistrer
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * Les entrées à ne pas flash dans la session lors d'une validation
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Enregistrer ou rapporter les exceptions
     */
    public function report(Throwable $exception): void
    {
        parent::report($exception);
    }

    /**
     * Rendre une exception en réponse HTTP
     */
    public function render($request, Throwable $exception)
    {
        return parent::render($request, $exception);
    }
}
