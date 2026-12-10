<?php
/**
 * Main website layout.
 *
 * @var \App\View\AppView $this
 */

$cakeDescription = 'Our Company';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= h($cakeDescription) ?> |
        <?= $this->fetch('title') ?>
    </title>

    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body>

    <header>
        <nav class="top-nav">
            <div class="top-nav-title">
                <?= $this->Html->link('Our Company', '/') ?>
            </div>

            <div class="top-nav-links">
                <?= $this->Html->link('Home', '/') ?>
                <?= $this->Html->link('About', '/about') ?>
                <?= $this->Html->link('Services', '/services') ?>
                <?= $this->Html->link('Projects', '/projects') ?>
                <?= $this->Html->link('Contact', '/contact') ?>
            </div>
        </nav>
    </header>

    <main class="main">
        <div class="container">

            <?= $this->Flash->render() ?>

            <?= $this->fetch('content') ?>

        </div>
    </main>

    <footer>
        <div class="container">
            <p>© <?= date('Y') ?> Our Company. All rights reserved.</p>
        </div>
    </footer>

    <?= $this->fetch('script') ?>

</body>
</html>
