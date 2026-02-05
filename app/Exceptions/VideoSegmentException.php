<?php

namespace App\Exceptions;


use Exception;
use Symfony\Component\HttpFoundation\Response;

class VideoSegmentException extends Exception
{
    protected $message = 'Token has expired or invalid';
    protected $code = Response::HTTP_FORBIDDEN;

    public function __construct($message = null)
    {
        parent::__construct($message ?? $this->message, $this->code);
    }
}
