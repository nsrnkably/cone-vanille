<?php
// Échappe une valeur avant de l'afficher (protection contre le XSS)
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}