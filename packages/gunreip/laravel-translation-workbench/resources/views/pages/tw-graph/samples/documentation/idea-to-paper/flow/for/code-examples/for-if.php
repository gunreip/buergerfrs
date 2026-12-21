<?php

$items = loadItems();
$count = count($items);
for ($index = 0; $index < $count; $index++) {
    $item = $items[$index];
    if ($item->enabled) {
        processItem($item);
    } else {
        recordSkippedItem($item);
    }
}
showSummary();
