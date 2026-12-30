<?php
// Connects the Assignment 1 booking form to index.php by renaming its fields.
$map = ['fullName'=>'customer_name', 'emailAddress'=>'email', 'phoneNumber'=>'phone', 'vehicleModel'=>'vehicle_model',
        'vehicleType'=>'vehicle_type', 'startDate'=>'start_date', 'endDate'=>'end_date'];
foreach ($map as $old => $new) {
    if (isset($_POST[$old])) $_POST[$new] = $_POST[$old];
}
require __DIR__ . '/index.php';
