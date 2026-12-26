<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Channel YouTube belum tersambung, atau izinnya sudah mati — owner harus connect (ulang).
 */
class YouTubeNotConnectedException extends RuntimeException
{
}
