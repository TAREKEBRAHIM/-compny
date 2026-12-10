<?php

/**
 * Home page.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Page $page
 */

$this->assign('title', $page->title);
?>

<section class="home-page">

    <h1><?= ($page->title) ?></h1>

    <p>
        <?= ($page->content) ?>
    </p>

    <div class="home-actions">
        <?= $this->Html->link('About Us', '/about') ?>

        <?= $this->Html->link('Contact Us', '/contact') ?>
    </div>

</section>