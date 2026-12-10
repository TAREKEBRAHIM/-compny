<?php

declare(strict_types=1);

namespace App\Controller\Admin;


class ProjectsController extends AppController
{
    public function index()
    {
        $projects = $this->fetchTable('Projects')->find()->all();

        $this->set(compact('projects'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Projects');
    }

    public function add()
    {
        $projects = $this->fetchTable('Projects');
        $project = $projects->newEmptyEntity();

        if ($this->request->is('post')) {
            $project = $projects->patchEntity($project, $this->request->getData());

            if ($projects->save($project)) {
                $this->Flash->success('Project added successfully.');
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set(compact('project'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Projects');
    }

    public function edit($id)
    {
        $projects = $this->fetchTable('Projects');
        $project = $projects->get($id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $project = $projects->patchEntity($project, $this->request->getData());

            if ($projects->save($project)) {
                $this->Flash->success('Project updated successfully.');
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set(compact('project'));

        $this->viewBuilder()
            ->setLayout('admin')
            ->setTemplatePath('Projects');
    }

    public function delete($id)
    {
        $projects = $this->fetchTable('Projects');
        $project = $projects->get($id);

        if ($projects->delete($project)) {
            $this->Flash->success('Project deleted successfully.');
        }

        return $this->redirect(['action' => 'index']);
    }
}