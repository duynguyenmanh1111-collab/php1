<?php

$action = $_GET['action'] ?? '/';

match ($action) {
    '/' => (new HomeController)->index(),
    'drinks' => (new DrinkController)->index(),
    'drinks-create' => (new DrinkController)->create(),
    'drinks-edit' => (new DrinkController)->edit(),
    'drinks-delete' => (new DrinkController)->delete(),
    'drinktypes' => (new DrinkTypeController)->index(),
    'drinktypes-create' => (new DrinkTypeController)->create(),
    'drinktypes-edit' => (new DrinkTypeController)->edit(),
    'drinktypes-delete' => (new DrinkTypeController)->delete(),
    default => (new HomeController)->index(),
};