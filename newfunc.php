<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';

function display_specs()
{
    global $con;
    $query = 'SELECT DISTINCT spec FROM doctb ORDER BY spec ASC';
    $result = mysqli_query($con, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $spec = e($row['spec']);
            echo '<option data-value="' . $spec . '">' . $spec . '</option>';
        }
    }
}

function display_docs()
{
    global $con;
    $query = 'SELECT username, docFees, spec FROM doctb ORDER BY username ASC';
    $result = mysqli_query($con, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $username = e($row['username']);
            $price = e($row['docFees']);
            $spec = e($row['spec']);
            echo '<option value="' . $username . '" data-value="' . $price . '" data-spec="' . $spec . '">' . $username . '</option>';
        }
    }
}
