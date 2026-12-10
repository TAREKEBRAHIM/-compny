<div class="row mb-3">
    <div class="col-12">
        <h4>Manage Projects</h4>
        <p class="text-muted">Add, edit and manage your company projects.</p>
    </div>
</div>

<div class="mb-3">
    <a href="/admin/projects/add" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Add New Project
    </a>
</div>

<div class="row">

    <?php foreach ($projects as $project): ?>

        <div class="col-md-6 col-lg-4">

            <div class="card card-primary card-outline mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-folder me-2"></i>
                        <?= h($project->title) ?>
                    </h5>
                </div>

                <div class="card-body">
                    <p class="text-muted">
                        <?= h($project->description) ?>
                    </p>
                </div>

                <div class="card-footer">

                    <a href="/admin/projects/edit/<?= $project->id ?>"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>
                        Edit
                    </a>

                    <?= $this->Form->postLink(
                        '<i class="bi bi-trash me-1"></i> Delete',
                        ['action' => 'delete', $project->id],
                        [
                            'confirm' => 'Are you sure?',
                            'class' => 'btn btn-danger btn-sm',
                            'escapeTitle' => false
                        ]
                    ) ?>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>
