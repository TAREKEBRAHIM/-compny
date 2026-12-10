<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

class ProjectsController extends AppController
{
    public function index()
    {
        $projects = $this->fetchTable('Projects')->find()->all();

        $this->set(compact('projects'));
    }
}