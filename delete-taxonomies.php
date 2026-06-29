<?php
require('../../../wp-load.php');

$attributes_to_delete = array('pa_platform', 'pa_region');

foreach ($attributes_to_delete as $attribute_name) {
    $attribute_id = wc_attribute_taxonomy_id_by_name($attribute_name);
    if ($attribute_id) {
        wc_delete_attribute($attribute_id);
        echo "Deleted attribute: $attribute_name\n";
    }
}
echo "Done.";
