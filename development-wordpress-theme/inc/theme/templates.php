<?php
/**
 * Page template helpers.
 *
 * @package development-wordpress-theme
 */

/**
 * Disable the block editor for pages using the ACF Flexible Content template.
 *
 * Block editor autosaves don't include ACF field data, which breaks previews.
 * The classic editor submits ACF fields with every autosave and preview.
 *
 * @param bool    $use_block_editor Whether the block editor is enabled for the post.
 * @param WP_Post $post             The post being edited.
 * @return bool
 */
function developmenttheme_disable_block_editor_for_acf_flex( $use_block_editor, $post ) {
	if ( 'page' === $post->post_type && 'template-acf-flex.php' === get_page_template_slug( $post ) ) {
		return false;
	}

	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'developmenttheme_disable_block_editor_for_acf_flex', 10, 2 );
