<?php
$c = @new mysqli("127.0.0.1", "root", "rahul143", "medical_store", 3306);

if ($c->connect_errno) {
    echo "FAILED: " . $c->connect_error . PHP_EOL;
} else {
    echo "SUCCESS: MySQL connection working" . PHP_EOL;
}
?>
