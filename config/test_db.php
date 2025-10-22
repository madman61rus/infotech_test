<?php
$db = require __DIR__ . '/db.php';
// test database! Important not to run tests on production or development databases
$db['dsn'] = 'mysql:host=' . (getenv('TEST_DB_HOST') ?: getenv('DB_HOST') ?: 'db') . ';port=' . (getenv('TEST_DB_PORT') ?: getenv('DB_PORT') ?: '3306') . ';dbname=' . (getenv('TEST_DB_NAME') ?: 'yii2basic_test');
$db['username'] = getenv('TEST_DB_USER') ?: getenv('DB_USER') ?: 'yii2';
$db['password'] = getenv('TEST_DB_PASSWORD') ?: getenv('DB_PASSWORD') ?: 'yii2';

return $db;
