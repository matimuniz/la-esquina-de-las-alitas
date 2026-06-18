<?php
session_start();

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'bd_la_esquina_de_las_alitas';

const SITE_NAME = 'La Esquina de las Alitas';
const SITE_URL = 'http://localhost/LaEsquinaDeLasAlitas';

function redirect(string $url): void
{
    if (!preg_match('/^(https?:)?\/\//i', $url) && !str_starts_with($url, 'mailto:')) {
        $url = rtrim(SITE_URL, '/') . '/' . ltrim($url, '/');
    }

    header('Location: ' . $url);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['usuario_id']);
}

function isAdmin(): bool
{
    return isLoggedIn() && ($_SESSION['rol'] ?? '') === 'Administrador';
}

function sanitize(string $value): string
{
    return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function formattedDate(string $date): string
{
    return date('d/m/Y', strtotime($date));
}
