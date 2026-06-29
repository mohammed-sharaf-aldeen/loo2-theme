<?php
require_once dirname(dirname(dirname(__DIR__))) . '/wp-load.php';

if (class_exists('G2A_Key_Table')) {
    G2A_Key_Table::create_table();
    echo "Table created automatically via G2A_Key_Table::create_table()\n";
} else {
    echo "Class G2A_Key_Table not found\n";
}
