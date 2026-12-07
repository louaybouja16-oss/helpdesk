<?php

function check(string $label, bool $condition): void
{
    echo ($condition ? '[OK]     ' : '[ECHEC]  ') . $label . PHP_EOL;
}

function checkThrows(string $label, callable $action, string $exceptionClass): void
{
    try {
        $action();
        check($label . ' (aucune exception)', false);
    } catch (Throwable $e) {
        check($label . ' -> ' . get_class($e) . ' : ' . $e->getMessage(), $e instanceof $exceptionClass);
    }
}
