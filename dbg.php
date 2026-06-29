<?php
require('../../../wp-load.php');
$html = file_get_contents(home_url('/shop/'));
file_put_contents('test.html', $html);
