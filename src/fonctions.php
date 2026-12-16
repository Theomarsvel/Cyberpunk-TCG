<?php
function rechercherParId(array $elements, int $id): ?array
{
    foreach ($elements as $element) {
        if ($element['id'] === $id) {
            return $element;
        }
    }

    return null;
}