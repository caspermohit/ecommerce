<?php
require_once __DIR__ . '/config/database.php';

if (isset($_POST['action'])) {
    $column = null;
    $values = null;
    if (isset($_POST['shop'])) {
        $column = 'Shop_Name';
        $values = $_POST['shop'];
    } elseif (isset($_POST['cat'])) {
        $column = 'Category';
        $values = $_POST['cat'];
    }
    if ($column !== null) {
        if (!is_array($values)) {
            $values = [$values];
        }
        [$placeholders, $binds] = bound_in_clause($values, 'v');
        if ($placeholders) {
            $sql = 'SELECT * FROM Product WHERE ' . $column . ' IN (' . implode(',', $placeholders) . ')';
            $stid = oci_parse($con, $sql);
            $bindStore = [];
            foreach ($binds as $key => $value) {
                $bindStore[$key] = $value;
                oci_bind_by_name($stid, ':' . $key, $bindStore[$key]);
            }
            if (oci_execute($stid)) {
                while ($row = oci_fetch_assoc($stid)) {
                    echo product_card($row);
                }
            }
        }
    }
}
