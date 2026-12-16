<?php

add_action('admin_menu', 'register_submenu_cloudflare');

function register_submenu_cloudflare(): void
{
	add_options_page(
		'Cloudflare',
		'Cloudflare',
		'manage_options',
		'gmcombr_option_cloudflare',
		'render_submenu_cloudflare'
	);
}

function render_submenu_cloudflare(): void
{
	if (! current_user_can('manage_options')) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html(get_admin_page_title()); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields('gmcombr_cloudflare_options');
			do_settings_sections('gmcombr_option_cloudflare');
			submit_button();
			?>
		</form>
	</div>
	<?php
}

add_action('admin_init', 'register_setting_r2');

function register_setting_r2(): void
{
	$settings = array(
		'option_r2_access_key',
		'option_r2_access_secret_key',
		'option_r2_access_id',
		'option_r2_bucket_name',
	);

	foreach ($settings as $setting) {
		register_setting(
			'gmcombr_cloudflare_options',
			$setting,
			array(
				'type' => 'string',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	}
}

add_action('admin_init', 'add_setting_field_r2');

function add_setting_field_r2(): void
{
	$fields = array(
		'option_r2_access_key' => 'Access Key',
		'option_r2_access_secret_key' => 'Access Secret Key',
		'option_r2_access_id' => 'Account ID',
		'option_r2_bucket_name' => 'Bucket Name',
	);

	foreach ($fields as $option_name => $label) {
		add_settings_field(
			$option_name . '_field',
			$label,
			'render_field_r2',
			'gmcombr_option_cloudflare',
			'section_r2',
			array('option_name' => $option_name)
		);
	}
}

function render_field_r2(array $args = array()): void
{
	$option_name = isset($args['option_name']) && is_string($args['option_name'])
		? $args['option_name']
		: '';
	$value = get_option($option_name, '');
	$value = is_string($value) ? $value : '';

	printf(
		'<input type="text" class="regular-text" name="%1$s" value="%2$s">',
		esc_attr($option_name),
		esc_attr($value)
	);
}

add_action('admin_init', 'add_sections_r2');

function add_sections_r2(): void
{
	add_settings_section(
		'section_r2',
		'R2',
		'render_section_r2',
		'gmcombr_option_cloudflare'
	);
}

function render_section_r2(): void
{
	echo '<p>' . esc_html__('Cloudflare R2 settings.', 'wpgmcombr') . '</p>';
}
