<?php
/**
 * Lightbox overlay output for the Broken Umbrella theme.
 *
 * Outputs the lightbox overlay HTML to the footer. The overlay is server-
 * rendered but hidden by default; the Interactivity API controls visibility
 * and populates it with per-post data when a post image is clicked.
 */

namespace Broken_Umbrella;

/**
 * Output the lightbox overlay HTML.
 *
 * The element starts hidden. data-wp-class--is-open toggles visibility via CSS.
 * All content is bound to global state, populated by the openLightbox action.
 * data-wp-on-document--keydown wires arrow key navigation and Escape to close.
 *
 * @return void
 */
function render_lightbox_overlay(): void {
	if ( ! is_home() && ! is_archive() && ! is_search() ) {
		return;
	}

	?>
	<div
		class="lightbox"
		data-wp-interactive="broken-umbrella"
		data-wp-class--is-open="state.isOpen"
		data-wp-bind--aria-hidden="!state.isOpen"
		data-wp-on-document--keydown="actions.handleKeydown"
		role="dialog"
		aria-modal="true"
		aria-label="<?php esc_attr_e( 'Image Lightbox', 'broken-umbrella' ); ?>"
		aria-hidden="true"
	>
		<div class="lightbox__backdrop" data-wp-on--click="actions.closeLightbox"></div>

		<div class="lightbox__content">

			<button
				class="lightbox__close"
				data-wp-on--click="actions.closeLightbox"
				aria-label="<?php esc_attr_e( 'Close lightbox', 'broken-umbrella' ); ?>"
			><?php esc_html_e( 'Close', 'broken-umbrella' ); ?></button>

			<div class="lightbox__frame-toggle" role="group" aria-label="<?php esc_attr_e( 'Frame style', 'broken-umbrella' ); ?>">
				<button
					class="lightbox__frame-btn"
					data-wp-class--is-active="state.isFrameBroken"
					data-wp-on--click="actions.setFrameBroken"
				><?php esc_html_e( 'Broken', 'broken-umbrella' ); ?></button>
				<button
					class="lightbox__frame-btn"
					data-wp-class--is-active="state.isFrameArt"
					data-wp-on--click="actions.setFrameArt"
				><?php esc_html_e( 'Art', 'broken-umbrella' ); ?></button>
			</div>

			<figure
				class="lightbox__figure"
				data-wp-class--is-frame-broken="state.isFrameBroken"
				data-wp-class--is-frame-art="state.isFrameArt"
			>
				<img
					class="lightbox__image"
					data-wp-bind--src="state.imageUrl"
					data-wp-bind--alt="state.title"
					src=""
					alt=""
				/>
			</figure>

			<div class="lightbox__info">

				<h2 class="lightbox__title" data-wp-text="state.title"></h2>

				<div class="lightbox__meta">
					<time class="lightbox__date" data-wp-text="state.date"></time>

					<ul class="lightbox__categories">
						<template data-wp-each="state.categories">
							<li><a data-wp-bind--href="context.item.url" data-wp-text="context.item.name"></a></li>
						</template>
					</ul>

					<ul class="lightbox__tags">
						<template data-wp-each="state.tags">
							<li><a data-wp-bind--href="context.item.url" data-wp-text="context.item.name"></a></li>
						</template>
					</ul>
				</div>

				<a
					class="lightbox__permalink"
					data-wp-bind--href="state.permalink"
					href="#"
				><?php esc_html_e( 'View Post', 'broken-umbrella' ); ?></a>

			</div>

			<nav class="lightbox__nav" aria-label="<?php esc_attr_e( 'Post navigation', 'broken-umbrella' ); ?>">
				<button
					class="lightbox__prev"
					data-wp-on--click="actions.prevPost"
					aria-label="<?php esc_attr_e( 'Previous post', 'broken-umbrella' ); ?>"
				>&larr;</button>

				<span class="lightbox__count" data-wp-text="state.countLabel"></span>

				<button
					class="lightbox__next"
					data-wp-on--click="actions.nextPost"
					aria-label="<?php esc_attr_e( 'Next post', 'broken-umbrella' ); ?>"
				>&rarr;</button>
			</nav>

		</div>

	</div>
	<?php
}
add_action( 'wp_footer', __NAMESPACE__ . '\render_lightbox_overlay' );
