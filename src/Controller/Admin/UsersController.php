<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Event\EventInterface;

class UsersController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['login']);
    }

    public function login()
    {
        $this->viewBuilder()->disableAutoLayout();
        $result = $this->Authentication->getResult();

        if ($result->isValid()) {
            return $this->redirect('/admin');
        }
    }


    public function logout()
    {
        $result = $this->Authentication->getResult();

        if ($result->isValid()) {
            $this->Authentication->logout();
        }

        return $this->redirect('/admin/login');
    }
}
