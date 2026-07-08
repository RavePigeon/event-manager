<?php

include ES_PLUGIN_DIR . 'admin/views/header.php';

$org = wp_parse_args(

es_get_organisation(),

array(

'name'=>'',

'charity'=>'',

'company'=>'',

'facebook'=>'',

'instagram'=>'',

'youtube'=>'',

'contact_email'=>'',

'contact_phone'=>''

)

);

?>

<form method="post" action="options.php">

<?php settings_fields('es_organisation_group'); ?>

<table class="form-table">

<tr>

<th>Organisation</th>

<td>

<input

type="text"

class="regular-text"

name="es_organisation[name]"

value="<?php echo esc_attr($org['name']); ?>">

</td>

</tr>

<tr>

<th>Facebook Page</th>

<td>

<input

type="url"

class="large-text"

name="es_organisation[facebook]"

value="<?php echo esc_attr($org['facebook']); ?>">

</td>

</tr>

<tr>

<th>Email</th>

<td>

<input

type="email"

class="regular-text"

name="es_organisation[contact_email]"

value="<?php echo esc_attr($org['contact_email']); ?>">

</td>

</tr>

</table>

<?php submit_button('Save Organisation'); ?>

</form>

<?php include ES_PLUGIN_DIR.'admin/views/footer.php'; ?>
