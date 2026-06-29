<?php
require('../../../wp-load.php');
$html = file_get_contents(home_url('/shop/'));
file_put_contents('shop-html-dump.html', $html);
echo "Dumped HTML";
