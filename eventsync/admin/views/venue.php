<?php

include ES_PLUGIN_DIR . 'admin/views/header.php';

$venue = wp_parse_args(

es_get_venue(),

array(

'name'=>'',

'address1'=>'',

'address2'=>'',

'town'=>'',

'county'=>'',

'postcode'=>'',

'country'=>'United Kingdom',

'lat'=>'',

'lng'=>'',

'w3w'=>'',

'maps_url'=>'',

'telephone'=>'',

'email'=>'',

'website'=>''

)

);

?>

<form method="post" action="options.php">

<?php

settings_fields(

'es_venue_group'

);

?>

<table class="form-table">

<tr>

<th>Venue Name</th>

<td>

<input

type="text"

class="regular-text"

name="es_venue[name]"

value="<?php echo esc_attr($venue['name']); ?>">

</td>

</tr>

<tr>

<th>Address 1</th>

<td>

<input

type="text"

class="regular-text"

name="es_venue[address1]"

value="<?php echo esc_attr($venue['address1']); ?>">

</td>

</tr>

<tr>

<th>Town</th>

<td>

<input

type="text"

class="regular-text"

name="es_venue[town]"

value="<?php echo esc_attr($venue['town']); ?>">

</td>

</tr>

<tr>

<th>Postcode</th>

<td>

<input

type="text"

class="regular-text"

name="es_venue[postcode]"

value="<?php echo esc_attr($venue['postcode']); ?>">

</td>

</tr>

<tr>

<th>Latitude</th>

<td>

<input

type="text"

class="regular-text"

name="es_venue[lat]"

value="<?php echo esc_attr($venue['lat']); ?>">

</td>

</tr>

<tr>

<th>Longitude</th>

<td>

<input

type="text"

class="regular-text"

name="es_venue[lng]"

value="<?php echo esc_attr($venue['lng']); ?>">

</td>

</tr>

<tr>

<th>Google Maps URL</th>

<td>

<input

type="url"

class="large-text"

name="es_venue[maps_url]"

value="<?php echo esc_attr($venue['maps_url']); ?>">

</td>

</tr>

</table>

<?php submit_button('Save Venue'); ?>

</form>

<?php

include ES_PLUGIN_DIR . 'admin/views/footer.php';
