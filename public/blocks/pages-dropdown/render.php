<?php
/**
 * Server-side render callback for the Pages Dropdown block.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Block default content.
 * @param WP_Block $block      Block instance.
 * @return string Returns the block content.
 */

declare(strict_types=1);

$dropdown_id = 'pages-dropdown-' . wp_unique_id();

$args = [
	'echo' => 0,
	'name' => $dropdown_id,
	'id' => $dropdown_id,
	'class' => trim('wp-block-pages-dropdown-pages-dropdown-select ' . ($attributes['className'] ?? '')),
	'show_option_none' => $attributes['showOptionNone'] ?? '',
	'show_option_all' => $attributes['showOptionAll'] ?? '',
	'orderby' => $attributes['orderBy'] ?? 'post_title',
	'order' => $attributes['order'] ?? 'ASC',
	'exclude_tree' => $attributes['excludeTree'] ?? '',
	'hierarchical' => $attributes['hierarchical'] ?? true,
	'depth' => $attributes['depth'] ?? 0,
];

// Remove empty values
$args = array_filter($args, function($value): bool {
	return $value !== '' && $value !== null;
});

$dropdown = wp_dropdown_pages($args);

// Convert page IDs to URLs if valueField is set to 'url'
$use_urls = ($attributes['valueField'] ?? 'url') === 'url';
if (!empty($dropdown) && $use_urls) {
	$dropdown = preg_replace_callback(
		'/value="(\d+)"/',
		function($matches) {
			$page_id = intval($matches[1]);
			if ($page_id > 0) {
				$page_url = get_permalink($page_id);
				return 'value="' . esc_attr($page_url) . '"';
			}
			return $matches[0];
		},
		$dropdown
	);
}

// JavaScript handling - different behavior based on value field
$js_action = $use_urls
	? 'if (this.value && this.value !== "-1") { window.location.href = this.value; }'
	: 'if (this.value && this.value !== "-1") { window.location.href = "' . home_url('/?page_id=') . '" + this.value; }';

if (empty($dropdown)) {
	printf(
		'<div %s><p>%s</p></div>',
		get_block_wrapper_attributes(['class' => 'wp-block-pages-dropdown-pages-dropdown']),
		esc_html__('No pages found.', 'pages-dropdown-block')
	);
	return;
}

// Add wrapper div and JavaScript for navigation
$wrapper_attributes = get_block_wrapper_attributes([
	'class' => 'wp-block-pages-dropdown-pages-dropdown',
]);

?>
<div <?php echo $wrapper_attributes; ?>>
	<?php echo $dropdown; ?>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function() {
		const dropdown = document.getElementById('<?php echo esc_js($dropdown_id); ?>');
		if (dropdown) {
			dropdown.addEventListener('change', function() {
				<?php echo $js_action; ?>
			});
		}
	});
</script>
