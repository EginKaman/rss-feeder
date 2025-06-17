<?php

declare(strict_types=1);

namespace App\Services\Feeder\Exceptions;

use App\Services\Feeder\Contracts\ClientException;
use Exception;

class ClientParameterException extends Exception implements ClientException {}
