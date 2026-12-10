<div class="row">
    <div class="col-md-8">

        <div class="card card-primary card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Service
                </h3>
            </div>

            <?= $this->Form->create($service) ?>

            <div class="card-body">

                <?= $this->Form->control('title', [
                    'label' => 'Service Title',
                    'class' => 'form-control mb-3'
                ]) ?>

                <?= $this->Form->control('description', [
                    'type' => 'textarea',
                    'label' => 'Service Description',
                    'class' => 'form-control',
                    'rows' => 6
                ]) ?>

            </div>

            <div class="card-footer">

                <?= $this->Form->button(
                    '<i class="bi bi-check-lg me-1"></i> Save Changes',
                    [
                        'class' => 'btn btn-primary',
                        'escapeTitle' => false
                    ]
                ) ?>

                <a href="/admin/services" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

            <?= $this->Form->end() ?>

        </div>

    </div>
</div>