<?php

function redirect(string $url)
{
    header("Location: $url");
    exit();
}

function e(string $value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}