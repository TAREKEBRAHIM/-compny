
<?php

/**
 * Routes configuration.
 *
 * This file connects URLs to controllers and their actions.
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    $routes->setRouteClass(DashedRoute::class);

    // Public Pages
    $routes->scope('/', function (RouteBuilder $builder): void {

        $builder->connect('/', [
            'controller' => 'Pages',
            'action' => 'home',
        ]);

        $builder->connect('/about', [
            'controller' => 'Pages',
            'action' => 'about',
        ]);

        $builder->connect('/contact', [
            'controller' => 'Pages',
            'action' => 'contact',
        ]);

        $builder->connect('/projects', [
            'controller' => 'Projects',
            'action' => 'index',
        ]);

        $builder->connect('/services', [
            'controller' => 'Services',
            'action' => 'index',
        ]);

        $builder->connect('/pages/*', 'Pages::display');

        $builder->fallbacks();
    });

    // Admin Pages
    $routes->prefix('Admin', function (RouteBuilder $builder): void {

        $builder->connect('/', [
            'controller' => 'Dashboard',
            'action' => 'index',
        ]);

        $builder->connect('/login', [
            'controller' => 'Users',
            'action' => 'login',
        ]);


        $builder->connect('/logout', [
            'controller' => 'Users',
            'action' => 'logout',
        ]);


        $builder->connect('/pages', [
            'controller' => 'Pages',
            'action' => 'index',
        ]);

        $builder->connect('/pages/edit/{id}', [
            'controller' => 'Pages',
            'action' => 'edit',
        ]);

        $builder->fallbacks();
    });
};
