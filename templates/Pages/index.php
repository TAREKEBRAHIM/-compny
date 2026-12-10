<div class="row mb-3">
    <div class="col-12">
        <h4>Manage Website Pages</h4>
        <p class="text-muted">Edit the content of your website pages.</p>
    </div>
</div>

<div class="row">

    <?php foreach ($pages as $page): ?>

        <div class="col-md-6 col-lg-4">

            <div class="card card-primary card-outline mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-text me-2"></i>
                        <?= h($page->title) ?>
                    </h5>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        <?= h($page->content) ?>
                    </p>

                </div>

                <div class="card-footer">
                    <a href="/admin/pages/edit/<?= $page->id ?>"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>
                        Edit Page
                    </a>
                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>
