<?php
require __DIR__ . '/../vendor/autoload.php';

use Kreait\Firebase\Factory;

$firebase = (new Factory)
    ->withServiceAccount(__DIR__ . '/firebase_credentials.json')
    ->withDatabaseUri('https://moivedb-default-rtdb.firebaseio.com') // <- set correct URL
    ->createDatabase();

return $firebase;
