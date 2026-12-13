<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Controllers\TicketController;

(new TicketController())->changeStatus();
