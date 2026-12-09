<?php

namespace App\Exceptions;

use RuntimeException;

class LastAdminException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('O sistema precisa de pelo menos um administrador ativo.');
    }
}
