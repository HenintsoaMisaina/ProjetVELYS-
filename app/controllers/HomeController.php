<?php

namespace app\controllers;

use app\models\Temoignage;
use flight\Engine;

class HomeController
{
    public function __construct(private Engine $app)
    {
    }

    public function temoignagesPublies(): array
    {
        return (new Temoignage($this->app->db()))->publies();
    }
}