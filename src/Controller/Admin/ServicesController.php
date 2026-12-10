<?php

declare(strict_types=1);

namespace App\Controller\Admin;

class ServicesController extends AppController

{
    public function index()
    {
        $services = $this->fetchTable('Services')->find()->all();

        $this->set(compact('services'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Services');
    }

    public function add()
    {
        $services = $this->fetchTable('Services');
        $service = $services->newEmptyEntity();

        if ($this->request->is('post')) {
            $service = $services->patchEntity($service, $this->request->getData());

            if ($services->save($service)) {
                $this->Flash->success('Service added successfully.');
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set(compact('service'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Services');
    }

    public function edit($id)
    {
        $services = $this->fetchTable('Services');
        $service = $services->get($id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $service = $services->patchEntity($service, $this->request->getData());

            if ($services->save($service)) {
                $this->Flash->success('Service updated successfully.');
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set(compact('service'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Services');
    }

    public function delete($id)
    {
        $services = $this->fetchTable('Services');
        $service = $services->get($id);

        if ($services->delete($service)) {
            $this->Flash->success('Service deleted successfully.');
        }

        return $this->redirect(['action' => 'index']);
    }
}