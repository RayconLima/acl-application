<?php

namespace App\Exceptions;

use App\Traits\RenderToJson;
use Exception;
use Illuminate\Http\Response;

class PermissionNotFoundException extends Exception
{
    use RenderToJson;
    
    protected $message  = 'Permission not found';
    protected $code     = Response::HTTP_NOT_FOUND;
}
