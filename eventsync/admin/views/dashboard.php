<?php

include ES_PLUGIN_DIR . 'admin/views/header.php';

$venue = es_get_venue();

$organisation = es_get_organisation();

?>

<h2>Welcome</h2>

<p>

EventSync is ready.

</p>

<table class="widefat striped">

<tbody>

<tr>

<th>Venue</th>

<td>

<?php

echo esc_html(

$venue['name'] ?? 'Not configured'

);

?>

</td>

</tr>

<tr>

<th>Organisation</th>

<td>

<?php

echo esc_html(

$organisation['name'] ?? 'Not configured'

);

?>

</td>

</tr>

<tr>

<th>Version</th>

<td>

<?php echo esc_html( ES_VERSION ); ?>

</td>

</tr>

</tbody>

</table>

<?php

include ES_PLUGIN_DIR . 'admin/views/footer.php';
