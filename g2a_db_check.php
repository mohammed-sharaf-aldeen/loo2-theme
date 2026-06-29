<?php
require_once dirname(dirname(dirname(__DIR__))) . '/wp-load.php';

if (!current_user_can('manage_options')) {
    die('Unauthorized');
}

global $wpdb;
$table_name = $wpdb->prefix . 'g2a_digital_keys';

echo "<h2>G2A Database Diagnostic</h2>";

if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
    echo "<p style='color:red'>Table $table_name DOES NOT exist!</p>";
    exit;
}

echo "<p style='color:green'>Table $table_name exists.</p>";

$total_keys = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
echo "<p>Total keys in table: $total_keys</p>";

if ($total_keys > 0) {
    $rows = $wpdb->get_results("SELECT id, order_id, product_name, created_at FROM $table_name ORDER BY id DESC LIMIT 10");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>WC Order ID</th><th>Customer ID (Owner)</th><th>Product</th><th>Date</th></tr>";
    foreach ($rows as $row) {
        $order = wc_get_order($row->order_id);
        $cust_id = $order ? $order->get_customer_id() : 'N/A';
        echo "<tr>";
        echo "<td>{$row->id}</td>";
        echo "<td>{$row->order_id}</td>";
        echo "<td>$cust_id</td>";
        echo "<td>{$row->product_name}</td>";
        echo "<td>{$row->created_at}</td>";
        echo "</tr>";
    }
    echo "</table>";
}

$current_user_id = get_current_user_id();
echo "<h3>Current User Debug</h3>";
echo "<p>Current Logged in User ID: $current_user_id</p>";

if ($current_user_id) {
    $order_ids = wc_get_orders([
        'customer_id' => $current_user_id,
        'status'      => ['completed', 'processing'],
        'limit'       => -1,
        'return'      => 'ids',
    ]);
    echo "<p>Orders found for this user (Completed/Processing): " . implode(', ', $order_ids) . "</p>";
}
