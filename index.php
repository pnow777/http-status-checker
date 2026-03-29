<?php declare(strict_types=1);

namespace App;

use App\Controller\AppController;

require_once('vendor/autoload.php');

$request = new Request($_SERVER, $_POST);
$app = (new AppController($request))->run();




