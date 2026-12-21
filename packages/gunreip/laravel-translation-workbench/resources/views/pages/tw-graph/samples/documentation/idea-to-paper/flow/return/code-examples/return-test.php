<?php

function notifyIfEnabled(bool $enabled, array &$events): void
{
    if (! $enabled) {
        return;
    }
    $events[] = 'notified';
     // Optional at the end of a void function.
}
