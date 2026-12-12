<?php

function getDbConnection(): PDO
{
    $host = getenv('DB_HOST') ?: 'aws-1-us-west-2.pooler.supabase.com';
    $port = getenv('DB_PORT') ?: '5432';
    $db   = getenv('DB_NAME') ?: 'postgres';
    $user = getenv('DB_USER') ?: 'postgres.hzofflxdmlswyqevkwfq';
    $pass = getenv('DB_PASS') ?: 'Edsonops123@';

    if ($pass === '') {
        throw new RuntimeException('Defina a variável de ambiente DB_PASS com a senha do banco.');
    }

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;sslmode=require',
        $host,
        $port,
        $db
    );

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
}