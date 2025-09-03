<?php
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function get_system_info($conn) {
    $query = "SELECT * FROM system_info";
    $result = mysqli_query($conn, $query);
    $system_info = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $system_info[$row['meta_field']] = $row['meta_value'];
    }
    return $system_info;
}
