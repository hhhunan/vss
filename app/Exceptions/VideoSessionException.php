<?php

namespace App\Exceptions;


use Exception;
use Symfony\Component\HttpFoundation\Response;

class VideoSessionException extends Exception
{
    protected $message = 'Session has expired or invalid';
    protected $code = Response::HTTP_FORBIDDEN;

    public function __construct($message = null)
    {
        parent::__construct($message ?? $this->message, $this->code);
    }
}
