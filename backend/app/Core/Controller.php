<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function json(mixed $data, int $status = 200): void
    {
        Response::json($data, $status);
    }


    protected function input(): array
    {
        $data = json_decode(file_get_contents('php://input') ?: '', true);

        return is_array($data) ? $data : [];
    }
}
