<h3>Add New Page</h3>

<?= $this->Form->create($page) ?>

<?= $this->Form->control('title', [
    'label' => 'Page Title'
]) ?>

<?= $this->Form->control('content', [
    'type' => 'textarea',
    'label' => 'Page Content'
]) ?>

<?= $this->Form->button('Add Page') ?>

<?= $this->Form->end() ?>
