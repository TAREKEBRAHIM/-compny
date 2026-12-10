<?php

declare(strict_types=1);

namespace App\Controller;

class ServicesController extends AppController
{
    public function index()

    {
        $services =  $this->fetchTable('Services')
            ->find()
            ->all();

        $this->set(compact('services'));
    }
    public function add()
    {
        $service = $this->fetchTable('Services')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service = $this->fetchTable('Services')->patchEntity(
                $service,
                $this->request->getData()
            );

            if ($this->fetchTable('Services')->save($service)) {
                $this->Flash->success('Service added successfully.');

                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Unable to add service.');
        }

        $this->set(compact('service'));
    }
}
