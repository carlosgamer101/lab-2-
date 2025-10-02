<?php
/**
 * Database Connection Class implementing Singleton Pattern
 * 
 * Design Pattern: Singleton
 * Purpose: Ensures only one database connection instance exists throughout the application
 * Benefits: Prevents multiple database connections, saves resources, provides global access point
 * 
 * The Singleton pattern is used here because:
 * 1. Database connections are expensive resources
 * 2. We want to reuse the same connection across the application
 * 3. It provides a global access point to the database
 */
class Database {
    private $connection;
    private static $instance = null;

    public function __construct() {
        $host = "localhost";
        $port = "3306";
        $dbName = "lab2_dp_basics";
        $username = "root";
        $password = "00000000";
        $dsn = "mysql:host=$host;port=$port;dbname=$dbName";

        // we establish the connection
        $this->connection = new PDO($dsn, $username, $password);

    }
    public function getConnection(): PDO {
        return $this->connection;
    }
    public static function getInstance(): Database {
        if (!self::$instance) 
            self::$instance = new self();
            return self::$instance;    
    }
}