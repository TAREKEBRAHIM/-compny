<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

class PagesController extends AppController
{
    public function home()
    {
        $page = $this->fetchTable('Pages')->get(4);

        $this->set('page', $page);
    }

    public function about()
    {
        $page = $this->fetchTable('Pages')->get(2);
        $this->set('page', $page);
    }

    public function contact()
    {
        $page = $this->fetchTable('Pages')->get(5);

        $this->set('page', $page);
    }
}
