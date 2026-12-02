<?php

function partial(string $__partial, array $__params = []): void
{
    extract($__params, EXTR_SKIP);
    include __DIR__ . '/../src/Views/partials/' . $__partial . '.php';
}
