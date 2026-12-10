<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

class PagesController extends AppController
{
    public function index()
    {
        $pages = $this->fetchTable('Pages')->find()->all();

        $this->set(compact('pages'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Pages');
    }

    public function edit($id)
    {
        $pages = $this->fetchTable('Pages');
        $page = $pages->get($id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $page = $pages->patchEntity($page, $this->request->getData());

            if ($pages->save($page)) {
                $this->Flash->success('Page updated successfully.');

                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set(compact('page'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Pages');
    }
}
