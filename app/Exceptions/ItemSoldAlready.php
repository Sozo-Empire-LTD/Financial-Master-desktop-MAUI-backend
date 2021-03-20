<?php
namespace App\Exceptions;

use Exception;

class ItemSoldAlready extends Exception
{
    public function __construct($message, $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function __toString()
    {
        return __CLASS__ . ": [{$this->code}]: {$this->message}\n";
    }

    public function render($request, Exception $exception)
    {
        logThis("A SQL error occurred. Details: " . $exception->getMessage());
    }


}

