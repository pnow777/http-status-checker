<?php
declare(strict_types=1);

namespace App;

class View
{
    public function render(?array $params): void
    {
        require_once("templates/page.php");
    }
}