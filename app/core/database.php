<?php

class Database
{
    private $connection;
    private $config;

    public function __construct()
    {
        try {

            $this->config = require __DIR__ . '/../../config/database.php';
            $dsn = "mysql:host={$this->config['host']};dbname={$this->config['database']};charset=utf8mb4";

            $this->connection = new PDO($dsn, $this->config['username'], $this->config['password']);

        } catch (PDOException $e) {

            throw $e;
        }
    }

    public function getConnection()
    {
        return $this->connection;
    }
}