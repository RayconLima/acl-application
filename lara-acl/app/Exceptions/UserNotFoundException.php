<?php

namespace App\Exceptions;

use App\Traits\RenderToJson;
use Exception;
use Illuminate\Http\Response;

class UserNotFoundException extends Exception
{
    use RenderToJson;
    
    protected $message  = 'User not found';
    protected $code     = Response::HTTP_NOT_FOUND;
}
