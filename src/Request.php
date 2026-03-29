<?php

declare(strict_types=1);

namespace App;

class Request
{
    private array $server;
    private array $post;

    public function __construct(array $server, array $post)
    {
        $this->server = $server;
        $this->post = $post;
    }

    public function isPost(): bool
    {
        return $this->server['REQUEST_METHOD'] === 'POST';
    }

    public function postParam(string $name, $default = null)
    {
        return $this->post[$name] ?? $default;
    }
}