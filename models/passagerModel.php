<?php
require_once dirname(__DIR__) . '/data/tabGlobal.php';

function rechercherPassager(int $numero)
{
    $passagers = consulterPassagers();
    return $passagers[$numero] ?? null;
}
