<div class="row mb-3">
    <div class="col-12">
        <h4>Manage Services</h4>
        <p class="text-muted">Adminlte test text</p>
    </div>
</div>

<div class="mb-3">
    <a href="/admin/services/add" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Add New Service
    </a>
</div>

<div class="row">

    <?php foreach ($services as $service): ?>

        <div class="col-md-6 col-lg-4">

            <div class="card card-primary card-outline mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-briefcase me-2"></i>
                        <?= h($service->title) ?>
                    </h5>
                </div>

                <div class="card-body">
                    <p class="text-muted">
                        <?= h($service->description) ?>
                    </p>
                </div>

                <div class="card-footer">

                    <a href="/admin/services/edit/<?= $service->id ?>"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>
                        Edit
                    </a>

                    <?= $this->Form->postLink(
                        '<i class="bi bi-trash me-1"></i> Delete',
                        ['action' => 'delete', $service->id],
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
