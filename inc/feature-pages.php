<?php
/**
 * Feature pages.
 *
 * 1. Adds a "Learn More" link to every feature card on the front page, pointing
 *    at /features/{slug}/ where {slug} is the card title run through
 *    sanitize_title() ("SEO & Google for Jobs" => "seo-google-for-jobs").
 *    A card that already links to /features/{slug}/ keeps that slug, so
 *    renaming a card does not move it to a new page.
 * 2. Creates the pages those links point to: a "Features" parent page and one
 *    child page per card, seeded with editable blocks (inc/blocks.php). A page
 *    is created once per card; existing pages are never modified, and a page
 *    you delete is not recreated. New cards get their page the next time the
 *    front page is viewed.
 *
 * Both work from the rendered front page HTML (any element with the
 * "feature-card" class), so it does not matter whether the cards are Group
 * blocks, a Custom HTML block, a pattern or a shortcode.
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL slug for a feature card title.
 *
 * @param string $title Card title (may contain markup or entities).
 * @return string
 */
function mjb_theme_feature_slug( $title ) {
	return sanitize_title( mjb_theme_feature_plain_text( $title ) );
}

/**
 * Slug from a card's own Learn More link, when it points at a feature page on this site.
 *
 * A card keeps linking to its page after its title is edited, so the grid, the
 * Features menu and the page sync follow the link rather than a new title slug.
 *
 * @param string $html Card markup.
 * @return string Slug, or '' when the card has no such link.
 */
function mjb_theme_feature_link_slug( $html ) {
	if ( ! preg_match_all( '/<a\b[^>]*>/i', $html, $tags ) ) {
		return '';
	}

	foreach ( $tags[0] as $tag ) {
		if ( ! preg_match( '/\bclass\s*=\s*"[^"]*\b(?:feature-link|wp-block-button__link)\b/i', $tag ) || ! preg_match( '/\bhref\s*=\s*"([^"]+)"/i', $tag, $href ) ) {
			continue;
		}

		$url  = html_entity_decode( $href[1], ENT_QUOTES );
		$host = wp_parse_url( $url, PHP_URL_HOST );

		if ( $host && strtolower( $host ) !== strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) ) {
			continue;
		}

		if ( preg_match( '#/features/([a-z0-9-]+)/?$#', (string) wp_parse_url( $url, PHP_URL_PATH ), $match ) ) {
			return $match[1];
		}
	}

	return '';
}

/**
 * Plain text from a fragment of block markup.
 *
 * @param string $html Markup.
 * @return string
 */
function mjb_theme_feature_plain_text( $html ) {
	$text = html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' );

	return trim( preg_replace( '/\s+/', ' ', $text ) );
}

/**
 * Find feature cards in rendered HTML.
 *
 * @param string $html Rendered markup.
 * @return array[] Cards in document order: title, description, slug, icon (inline SVG), close (offset of the card's closing tag).
 */
function mjb_theme_scan_feature_cards( $html ) {
	$cards = array();

	if ( false === strpos( $html, 'feature-card' ) ) {
		return $cards;
	}

	if ( ! preg_match_all( '/<div\b[^>]*\bclass\s*=\s*(["\'])([^"\']*)\1[^>]*>/i', $html, $opens, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
		return $cards;
	}

	$skip_until = 0;

	foreach ( $opens as $open ) {
		$start = $open[0][1];

		if ( $start < $skip_until || ! in_array( 'feature-card', preg_split( '/\s+/', trim( $open[2][0] ) ), true ) ) {
			continue;
		}

		// Walk forward to the matching closing tag.
		$offset = $start + strlen( $open[0][0] );
		$depth  = 1;
		$close  = false;

		while ( $depth > 0 && preg_match( '/<div\b|<\/div\s*>/i', $html, $tag, PREG_OFFSET_CAPTURE, $offset ) ) {
			if ( '/' === $tag[0][0][1] ) {
				--$depth;
				$close = $tag[0][1];
			} else {
				++$depth;
			}

			$offset = $tag[0][1] + strlen( $tag[0][0] );
		}

		if ( $depth > 0 || false === $close ) {
			continue;
		}

		$skip_until = $close;
		$inner      = substr( $html, $start, $close - $start );

		if ( ! preg_match( '/<h([2-4])\b[^>]*>(.*?)<\/h\1\s*>/is', $inner, $heading ) ) {
			continue;
		}

		$title = mjb_theme_feature_plain_text( $heading[2] );
		$slug  = mjb_theme_feature_link_slug( $inner );

		if ( '' === $slug ) {
			$slug = mjb_theme_feature_slug( $title );
		}

		if ( '' === $slug ) {
			continue;
		}

		$description = preg_match( '/<p\b[^>]*>(.*?)<\/p\s*>/is', $inner, $paragraph ) ? mjb_theme_feature_plain_text( $paragraph[1] ) : '';
		$points      = array();

		// Optional short bullet points under the summary (<ul class="feature-points">).
		if ( preg_match( '/<ul\b[^>]*\bfeature-points\b[^>]*>(.*?)<\/ul\s*>/is', $inner, $list ) && preg_match_all( '/<li\b[^>]*>(.*?)<\/li\s*>/is', $list[1], $items ) ) {
			$points = array_values( array_filter( array_map( 'mjb_theme_feature_plain_text', $items[1] ) ) );
		}

		$cards[] = array(
			'title'       => $title,
			'description' => $description,
			'points'      => $points,
			'slug'        => $slug,
			'icon'        => preg_match( '/<svg\b.*?<\/svg>/is', $inner, $svg ) ? $svg[0] : '',
			'close'       => $close,
			'start'       => $start,
			'open'        => $open[0][0],
			'has_link'    => false !== strpos( $inner, 'feature-link' ),
		);
	}

	return $cards;
}

/**
 * Feature cards (slug, title, description, icon) in front page order.
 *
 * Recorded whenever the front page is rendered. If nothing is recorded yet,
 * the front page content is rendered here once so menus never start empty.
 *
 * @return array[]
 */
function mjb_theme_get_feature_cards() {
	$cards = get_option( 'mjb_theme_feature_cards', null );

	if ( is_array( $cards ) && ! empty( $cards ) ) {
		return mjb_theme_feature_cards_text( $cards );
	}

	static $built = null;

	if ( null !== $built ) {
		return $built;
	}

	$built    = array();
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( $front instanceof WP_Post ) {
		$seen = array();

		foreach ( mjb_theme_scan_feature_cards( do_shortcode( do_blocks( $front->post_content ) ) ) as $card ) {
			if ( isset( $seen[ $card['slug'] ] ) ) {
				continue;
			}

			$seen[ $card['slug'] ] = true;
			$built[]               = array(
				'slug'        => $card['slug'],
				'title'       => $card['title'],
				'description' => $card['description'],
				'icon'        => $card['icon'],
			);
		}

		if ( ! empty( $built ) ) {
			update_option( 'mjb_theme_feature_cards', $built );
		}
	}

	return mjb_theme_feature_cards_text( $built );
}

/**
 * Card titles and descriptions with [mjb_doc] rendered (CV or Resume).
 *
 * @param array[] $cards Cards.
 * @return array[]
 */
function mjb_theme_feature_cards_text( $cards ) {
	foreach ( $cards as $index => $card ) {
		foreach ( array( 'title', 'description' ) as $key ) {
			if ( isset( $card[ $key ] ) ) {
				$cards[ $index ][ $key ] = mjb_theme_doc_text( $card[ $key ] );
			}
		}

		if ( ! empty( $card['points'] ) && is_array( $card['points'] ) ) {
			$cards[ $index ]['points'] = array_map( 'mjb_theme_doc_text', $card['points'] );
		}
	}

	return $cards;
}

/**
 * Inline SVG for a feature icon, or a generic icon when none is usable.
 *
 * Icons are the site's own front page markup; anything that is not a plain
 * inline SVG falls back to the default.
 *
 * @param string $icon Recorded icon markup.
 * @return string
 */
function mjb_theme_feature_icon( $icon ) {
	$icon = (string) $icon;

	if ( '' === $icon || ! preg_match( '/^<svg\b[^>]*>.*<\/svg>$/is', $icon ) || preg_match( '/<script|<foreignObject|\son\w+\s*=|javascript:/i', $icon ) ) {
		return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/><path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/></svg>';
	}

	return $icon;
}

/**
 * The /features/ parent page, if it exists.
 *
 * @return WP_Post|null
 */
function mjb_theme_get_features_page() {
	static $page = false;

	if ( false === $page ) {
		$found = get_page_by_path( 'features' );
		$page  = $found instanceof WP_Post ? $found : null;
	}

	return $page;
}

/**
 * Feature tiles (icon, title, description, Learn More) for the Features page
 * and the "More features" row on individual feature pages.
 *
 * @param array[] $cards   Feature cards.
 * @param string  $heading Heading tag for tile titles.
 * @return string
 */
function mjb_theme_feature_tiles( $cards, $heading = 'h2' ) {
	$arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
	// The full list (the Features page) gets the category filter; a "More features" row does not.
	$html = ( count( $cards ) > 6 ? mjb_theme_feature_filter( $cards ) : '' ) . '<div class="mjb-feature-grid">';

	foreach ( $cards as $card ) {
		$url   = home_url( '/features/' . $card['slug'] . '/' );
		$meta  = mjb_theme_feature_meta( $card['slug'], $card['title'] );
		$html .= sprintf(
			'<article class="mjb-feature-tile mjb-fcard%9$s" data-mjb-cats="%10$s">%11$s<span class="mjb-feature-tile__icon" aria-hidden="true">%1$s</span><%2$s class="mjb-feature-tile__title"><a href="%3$s">%4$s</a></%2$s>%5$s<a class="btn btn-outline btn-sm mjb-feature-tile__link" href="%3$s" aria-label="%6$s">%7$s%8$s</a></article>',
			mjb_theme_feature_icon( isset( $card['icon'] ) ? $card['icon'] : '' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Checked inline SVG.
			'h3' === $heading ? 'h3' : 'h2',
			esc_url( $url ),
			esc_html( $card['title'] ),
			( ! empty( $card['description'] ) ? '<p class="mjb-feature-tile__text">' . esc_html( $card['description'] ) . '</p>' : '' ) . mjb_theme_feature_points_html( isset( $card['points'] ) ? $card['points'] : array(), 'mjb-feature-tile__points' ),
			/* translators: %s: feature name */
			esc_attr( sprintf( __( 'Learn more about %s', 'modern-job-board-theme' ), $card['title'] ) ),
			esc_html__( 'Learn More', 'modern-job-board-theme' ),
			$arrow,
			esc_attr( ( $meta['tier'] ? ' mjb-fcard--' . $meta['tier'] : '' ) . ( $meta['new'] ? ' mjb-fcard--new' : '' ) ),
			esc_attr( implode( ' ', $meta['cats'] ) ),
			mjb_theme_feature_badges( $meta ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built escaped.
		);
	}

	return $html . '</div>';
}

/**
 * Call-to-action band shown under the feature tiles.
 *
 * @return string
 */
function mjb_theme_feature_cta() {
	return sprintf(
		'<div class="mjb-feature-cta"><div class="mjb-feature-cta__text"><h2 class="mjb-feature-cta__title">%1$s</h2><p>%2$s</p></div><div class="mjb-feature-cta__actions"><a class="btn btn-primary" href="%3$s">%4$s</a><a class="btn btn-outline" href="%5$s" target="_blank" rel="noopener noreferrer">%6$s</a></div></div>',
		esc_html__( 'Ready to run your own job board?', 'modern-job-board-theme' ),
		esc_html__( 'Start free on your own WordPress site, or try every feature in the live demo first.', 'modern-job-board-theme' ),
		esc_url( mjb_theme_get_started_url() ),
		esc_html__( 'Get Started Free', 'modern-job-board-theme' ),
		esc_url( home_url( '/jobs/' ) ),
		esc_html__( 'Live Demo', 'modern-job-board-theme' )
	);
}

/**
 * Fallback until the pages hold these as blocks (see inc/conversion.php).
 * Features page: the full grid of feature tiles. Individual feature pages: a
 * "More features" row. Both end with the call-to-action band.
 *
 * @param string $content Rendered post content.
 * @return string
 */
function mjb_theme_feature_pages_content( $content ) {
	// Superseded by blocks in the page content once inc/conversion.php has run.
	if ( get_option( 'mjb_theme_blocks_converted' ) || is_admin() || ! is_page() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$features_page = mjb_theme_get_features_page();
	$post          = get_post();

	if ( ! $features_page || ! $post instanceof WP_Post || false !== strpos( $content, 'mjb-feature-grid' ) ) {
		return $content;
	}

	$cards = mjb_theme_get_feature_cards();

	if ( empty( $cards ) ) {
		return $content;
	}

	if ( (int) $post->ID === (int) $features_page->ID ) {
		return $content . '<div class="mjb-feature-index">' . mjb_theme_feature_tiles( $cards, 'h2' ) . mjb_theme_feature_cta() . '</div>';
	}

	if ( (int) $post->post_parent !== (int) $features_page->ID ) {
		return $content;
	}

	// The next three features after this one, wrapping round.
	$slugs  = array_column( $cards, 'slug' );
	$index  = array_search( $post->post_name, $slugs, true );
	$others = array();
	$count  = count( $cards );

	for ( $i = 1; $i < $count && count( $others ) < 3; $i++ ) {
		$others[] = $cards[ ( ( false === $index ? -1 : $index ) + $i ) % $count ];
	}

	if ( empty( $others ) ) {
		return $content;
	}

	$more = sprintf(
		'<section class="mjb-feature-more"><div class="mjb-feature-more__head"><h2 class="mjb-feature-more__title">%1$s</h2><a class="mjb-feature-more__all" href="%2$s">%3$s</a></div>%4$s%5$s</section>',
		esc_html__( 'More features', 'modern-job-board-theme' ),
		esc_url( get_permalink( $features_page ) ),
		esc_html__( 'All features', 'modern-job-board-theme' ),
		mjb_theme_feature_tiles( $others, 'h3' ),
		mjb_theme_feature_cta()
	);

	return $content . $more;
}
add_filter( 'the_content', 'mjb_theme_feature_pages_content', 20 );

/**
 * One-off: the Features page was first created with a plain list of links as
 * its content. The page now renders the tile grid itself, so clear that list
 * (only if it is still exactly the generated list) and give the page an intro.
 */
function mjb_theme_upgrade_features_page() {
	if ( get_option( 'mjb_theme_features_page_upgraded' ) || wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$page = mjb_theme_get_features_page();

	if ( ! $page ) {
		return;
	}

	update_option( 'mjb_theme_features_page_upgraded', 1, false );

	$generated = '/^\s*<!-- wp:list -->\s*<ul class="wp-block-list">(\s*<!-- wp:list-item -->\s*<li><a href="[^"]*\/features\/[^"]*">[^<]*<\/a><\/li>\s*<!-- \/wp:list-item -->)+\s*<\/ul>\s*<!-- \/wp:list -->\s*$/';

	if ( ! preg_match( $generated, $page->post_content ) ) {
		return;
	}

	$update = array(
		'ID'           => $page->ID,
		'post_content' => '',
	);

	if ( '' === trim( (string) $page->post_excerpt ) ) {
		$update['post_excerpt'] = __( 'Everything Modern Job Board does, feature by feature.', 'modern-job-board-theme' );
	}

	wp_update_post( wp_slash( $update ) );
}
add_action( 'init', 'mjb_theme_upgrade_features_page', 99 );

/**
 * A card's bullet points.
 *
 * @param string[] $points Point texts.
 * @param string   $class  List class.
 * @return string
 */
function mjb_theme_feature_points_html( $points, $class ) {
	$points = array_filter( array_map( 'strval', (array) $points ) );

	if ( ! $points ) {
		return '';
	}

	return '<ul class="' . esc_attr( $class ) . '">' . implode( '', array_map( static function ( $point ) {
		return '<li>' . esc_html( $point ) . '</li>';
	}, $points ) ) . '</ul>';
}

/**
 * Feature categories for the filter above the full grid, in display order.
 *
 * @return string[] key => label.
 */
function mjb_theme_feature_categories() {
	return array(
		'seekers'      => __( 'Job Seekers', 'modern-job-board-theme' ),
		'employers'    => __( 'Employers & Recruiters', 'modern-job-board-theme' ),
		'monetization' => __( 'Monetization & AI', 'modern-job-board-theme' ),
		'developers'   => __( 'Developers & Admin', 'modern-job-board-theme' ),
	);
}

/**
 * A feature's categories, card tag, plan and whether it is new.
 *
 * Plans come from the title ("... (Pro)", "... (Business)"); features the
 * theme does not know get categories from words in their slug.
 *
 * @param string $slug  Feature slug.
 * @param string $title Feature title.
 * @return array{cats: string[], tag: string, tier: string, new: bool}
 */
function mjb_theme_feature_meta( $slug, $title = '' ) {
	$slug  = mjb_theme_seo_page_slug( $slug );
	$known = array(
		'frontend-job-submission'          => array( array( 'employers' ), __( 'Core', 'modern-job-board-theme' ) ),
		'predictive-search-pretty-urls'    => array( array( 'seekers' ), __( 'Search', 'modern-job-board-theme' ) ),
		'pay-transparency'                 => array( array( 'seekers', 'employers' ), __( 'Pay', 'modern-job-board-theme' ) ),
		'employer-candidate-accounts'      => array( array( 'seekers', 'employers' ), __( 'Accounts', 'modern-job-board-theme' ) ),
		'hiring-pipeline'                  => array( array( 'employers' ), __( 'Hiring', 'modern-job-board-theme' ) ),
		'private-resumes-cvs'              => array( array( 'employers', 'developers' ), __( 'Privacy', 'modern-job-board-theme' ) ),
		'woocommerce-monetization-pro'     => array( array( 'monetization' ), __( 'Payments', 'modern-job-board-theme' ) ),
		'gutenberg-blocks'                 => array( array( 'developers' ), __( 'WordPress', 'modern-job-board-theme' ) ),
		MJB_THEME_SEO_PAGE                 => array( array( 'developers' ), __( 'SEO, AEO & GEO', 'modern-job-board-theme' ) ),
		'custom-fields-imports-pro'        => array( array( 'developers' ), __( 'Data', 'modern-job-board-theme' ) ),
		'rest-api-feeds-webhooks-business' => array( array( 'developers' ), __( 'API', 'modern-job-board-theme' ) ),
		'job-alerts-saved-jobs-talent'     => array( array( 'seekers', 'employers' ), __( 'Alerts', 'modern-job-board-theme' ) ),
		'jobs-map-promotions'              => array( array( 'seekers', 'monetization' ), __( 'Discovery', 'modern-job-board-theme' ) ),
		'admin-dashboard-jobs-console'     => array( array( 'developers' ), __( 'Admin', 'modern-job-board-theme' ) ),
		'company-pages-careers-mode'       => array( array( 'employers' ), __( 'Employer brand', 'modern-job-board-theme' ) ),
		'recruiter-mcp-business'           => array( array( 'employers', 'monetization' ), __( 'AI', 'modern-job-board-theme' ) ),
		'ai-tools-pro'                     => array( array( 'employers', 'monetization' ), __( 'AI', 'modern-job-board-theme' ) ),
		'job-buddy-pro'                    => array( array( 'seekers', 'monetization' ), __( 'AI', 'modern-job-board-theme' ) ),
	);

	if ( isset( $known[ $slug ] ) ) {
		list( $cats, $tag ) = $known[ $slug ];
	} else {
		$cats = array();
		$map  = array(
			'seekers'      => '/candidate|seeker|alert|search|apply/',
			'employers'    => '/employer|recruit|company|hiring|applic/',
			'monetization' => '/pay|price|monet|woo|ai|credit/',
			'developers'   => '/api|admin|block|import|field|seo|webhook|feed/',
		);

		foreach ( $map as $cat => $pattern ) {
			if ( preg_match( $pattern, $slug ) ) {
				$cats[] = $cat;
			}
		}

		$cats = $cats ? $cats : array( 'employers' );
		$tag  = __( 'Feature', 'modern-job-board-theme' );
	}

	$tier = '';

	if ( preg_match( '/\(\s*business\s*\)\s*$/i', $title ) || preg_match( '/-business$/', $slug ) ) {
		$tier = 'business';
	} elseif ( preg_match( '/\(\s*pro\s*\)\s*$/i', $title ) || preg_match( '/-pro$/', $slug ) ) {
		$tier = 'pro';
	}

	/**
	 * Feature slugs that get a "New" badge on their cards.
	 *
	 * @param string[] $slugs
	 */
	$new = (array) apply_filters( 'mjb_theme_new_features', array( 'hiring-pipeline', 'pay-transparency' ) );

	return array(
		'cats' => $cats,
		'tag'  => $tag,
		'tier' => $tier,
		'new'  => in_array( $slug, $new, true ),
	);
}

/**
 * The badges at the top of a feature card: New, then the plan (Pro or
 * Business) or else the feature's tag.
 *
 * @param array $meta From mjb_theme_feature_meta().
 * @return string
 */
function mjb_theme_feature_badges( $meta ) {
	$html = '';

	if ( $meta['new'] ) {
		$html .= '<span class="mjb-fbadge mjb-fbadge--new"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>' . esc_html__( 'New', 'modern-job-board-theme' ) . '</span>';
	}

	if ( 'business' === $meta['tier'] ) {
		$html .= '<span class="mjb-fbadge mjb-fbadge--business">' . esc_html__( 'Business', 'modern-job-board-theme' ) . '</span>';
	} elseif ( 'pro' === $meta['tier'] ) {
		$html .= '<span class="mjb-fbadge mjb-fbadge--pro">' . esc_html__( 'Pro', 'modern-job-board-theme' ) . '</span>';
	} else {
		$html .= '<span class="mjb-fbadge">' . esc_html( $meta['tag'] ) . '</span>';
	}

	return '<span class="mjb-fbadges">' . $html . '</span>';
}

/**
 * A home page card's opening tag with its plan class and categories.
 *
 * @param string $open Opening <div> tag.
 * @param array  $meta From mjb_theme_feature_meta().
 * @return string
 */
function mjb_theme_feature_card_open( $open, $meta ) {
	$classes = ' mjb-fcard' . ( $meta['tier'] ? ' mjb-fcard--' . $meta['tier'] : '' ) . ( $meta['new'] ? ' mjb-fcard--new' : '' );
	$open    = preg_replace( '/\bclass\s*=\s*(["\'])(.*?)\1/', 'class=$1$2' . $classes . '$1', $open, 1 );

	return preg_replace( '/>$/', ' data-mjb-cats="' . esc_attr( implode( ' ', $meta['cats'] ) ) . '">', $open, 1 );
}

/**
 * Category filter for a full grid of feature cards.
 *
 * @param array[] $cards Cards with slug and title.
 * @return string
 */
function mjb_theme_feature_filter( $cards ) {
	$counts = array();

	foreach ( $cards as $card ) {
		foreach ( mjb_theme_feature_meta( $card['slug'], $card['title'] )['cats'] as $cat ) {
			$counts[ $cat ] = isset( $counts[ $cat ] ) ? $counts[ $cat ] + 1 : 1;
		}
	}

	wp_enqueue_script( 'mjb-feature-filter' );

	$html = '<div class="mjb-ffilter" role="toolbar" aria-label="' . esc_attr__( 'Filter features', 'modern-job-board-theme' ) . '">'
		. '<button type="button" class="mjb-ffilter__btn is-active" aria-pressed="true" data-mjb-filter="all">' . esc_html__( 'All Features', 'modern-job-board-theme' ) . '<span class="mjb-ffilter__count">' . count( $cards ) . '</span></button>';

	foreach ( mjb_theme_feature_categories() as $cat => $label ) {
		if ( empty( $counts[ $cat ] ) ) {
			continue;
		}

		$html .= '<button type="button" class="mjb-ffilter__btn" aria-pressed="false" data-mjb-filter="' . esc_attr( $cat ) . '">' . esc_html( $label ) . '<span class="mjb-ffilter__count">' . (int) $counts[ $cat ] . '</span></button>';
	}

	return $html . '</div><p class="screen-reader-text" role="status" data-mjb-filter-status></p>';
}

/**
 * Where the <div> that opens at an offset closes (the offset of its "</div>").
 *
 * @param string $html  HTML.
 * @param int    $start Offset of the opening tag.
 * @return int|false
 */
function mjb_theme_div_end( $html, $start ) {
	$offset = strpos( $html, '>', $start );
	$depth  = 1;

	while ( false !== $offset && preg_match( '/<div\b|<\/div\s*>/i', $html, $tag, PREG_OFFSET_CAPTURE, $offset ) ) {
		$depth += '/' === $tag[0][0][1] ? -1 : 1;

		if ( 0 === $depth ) {
			return $tag[0][1];
		}

		$offset = $tag[0][1] + strlen( $tag[0][0] );
	}

	return false;
}

/**
 * Home page: the category filter above the features grid and the plan band
 * under it.
 *
 * @param string  $content Rendered home page content.
 * @param array[] $cards   Its feature cards.
 * @return string
 */
function mjb_theme_feature_grid_extras( $content, $cards ) {
	if ( ! preg_match( '/<div\b[^>]*\bclass\s*=\s*"[^"]*\bfeatures-grid\b[^"]*"[^>]*>/i', $content, $grid, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}

	$start = $grid[0][1];
	$end   = mjb_theme_div_end( $content, $start );

	if ( false === $end ) {
		return $content;
	}

	$band = '<div class="mjb-fband"><span class="mjb-fband__icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg></span>'
		. '<div class="mjb-fband__text"><strong>' . sprintf(
			/* translators: 1: "Pro" badge, 2: "Business" badge */
			esc_html__( 'Every feature is in the free plugin unless it says %1$s or %2$s.', 'modern-job-board-theme' ),
			'<span class="mjb-fbadge mjb-fbadge--pro">' . esc_html__( 'Pro', 'modern-job-board-theme' ) . '</span>',
			'<span class="mjb-fbadge mjb-fbadge--business">' . esc_html__( 'Business', 'modern-job-board-theme' ) . '</span>'
		) . '</strong>'
		. '<span class="mjb-fband__sub">' . esc_html__( 'Start free on your own WordPress site, and add Pro or Business when you need them.', 'modern-job-board-theme' ) . '</span></div>'
		. '<a class="btn btn-white mjb-fband__btn" href="#pricing">' . esc_html__( 'Compare Plans', 'modern-job-board-theme' ) . '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></div>';

	$close = strpos( $content, '>', $end ) + 1;
	$extra = count( array_filter( array_column( $cards, 'slug' ), 'mjb_theme_home_card_is_extra' ) );

	// The essentials first, and a button for the rest.
	if ( $extra && $extra < count( $cards ) ) {
		$band    = mjb_theme_home_more_button( count( $cards ) ) . $band;
		$content = substr_replace( $content, $band, $close, 0 );
		$content = substr_replace( $content, preg_replace( '/\bfeatures-grid\b/', 'features-grid is-short', $grid[0][0], 1 ), $start, strlen( $grid[0][0] ) );
	} else {
		$content = substr_replace( $content, $band, $close, 0 );
	}

	return substr_replace( $content, mjb_theme_feature_filter( $cards ), $start, 0 );
}

/**
 * Plain "Learn More" link for a feature card (used when a card is raw HTML, or
 * before the buttons have been converted to blocks).
 *
 * @param string $slug  Feature slug.
 * @param string $title Feature title.
 * @return string
 */
function mjb_theme_learn_more_link( $slug, $title ) {
	return sprintf(
		'<a class="btn btn-outline btn-sm feature-link" href="%1$s" aria-label="%2$s">%3$s<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>',
		esc_url( home_url( '/features/' . $slug . '/' ) ),
		/* translators: %s: feature name */
		esc_attr( sprintf( __( 'Learn more about %s', 'modern-job-board-theme' ), $title ) ),
		esc_html__( 'Learn More', 'modern-job-board-theme' )
	);
}

/**
 * Record the front page feature cards and queue page creation for any card
 * that does not have a page yet. Until the Learn More buttons have been
 * converted to blocks, also add them to the cards here.
 *
 * @param string $content Rendered post content.
 * @return string
 */
function mjb_theme_feature_card_links( $content ) {
	if ( is_admin() || ! is_front_page() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$cards = mjb_theme_scan_feature_cards( $content );

	if ( empty( $cards ) ) {
		return $content;
	}

	$features = array();
	$menu     = array();

	foreach ( $cards as $card ) {
		if ( ! isset( $features[ $card['slug'] ] ) ) {
			$features[ $card['slug'] ] = array(
				'title'       => $card['title'],
				'description' => $card['description'],
			);

			$menu[] = array(
				'slug'        => $card['slug'],
				'title'       => $card['title'],
				'description' => $card['description'],
				'points'      => $card['points'],
				'icon'        => $card['icon'],
			);
		}
	}

	// Card list for the Features mega menu (inc/navigation.php), refreshed when the cards change.
	if ( get_option( 'mjb_theme_feature_cards' ) !== $menu ) {
		update_option( 'mjb_theme_feature_cards', $menu );
	}

	// Once the buttons are real blocks in the page (inc/conversion.php), nothing is added here:
	// a card without a button is then a choice made in the editor.
	$generate_links = 'blocks' !== get_option( 'mjb_theme_home_links' );

	// Insert from the last card backwards so earlier offsets stay valid.
	foreach ( array_reverse( $cards ) as $card ) {
		if ( $generate_links && ! $card['has_link'] ) {
			$content = substr_replace( $content, mjb_theme_learn_more_link( $card['slug'], $card['title'] ), $card['close'], 0 );
		}

		// Tag, plan and New badges first in the card, and the categories for the filter.
		$meta    = mjb_theme_feature_meta( $card['slug'], $card['title'] );
		$open    = mjb_theme_feature_card_open( $card['open'], $meta );

		// All but the essentials wait behind "Show All Features".
		if ( mjb_theme_home_card_is_extra( $card['slug'] ) ) {
			$open = preg_replace( '/\bmjb-fcard\b/', 'mjb-fcard mjb-fcard--extra', $open, 1 );
		}

		$content = substr_replace( $content, $open . mjb_theme_feature_badges( $meta ), $card['start'], strlen( $card['open'] ) );
	}

	$content = mjb_theme_feature_grid_extras( $content, $cards );

	mjb_theme_queue_feature_pages( $features, get_post() );

	return $content;
}
add_filter( 'the_content', 'mjb_theme_feature_card_links', 20 );

/**
 * Create missing feature pages once the response has been sent.
 *
 * @param array        $features Features keyed by slug.
 * @param WP_Post|null $front    Front page post (for the author).
 */
function mjb_theme_queue_feature_pages( $features, $front ) {
	static $queued = false;

	if ( $queued || empty( $features ) ) {
		return;
	}

	$state     = mjb_theme_feature_pages_state();
	$signature = md5( wp_json_encode( array_keys( $features ) ) );

	if ( $signature === $state['signature'] ) {
		return;
	}

	$queued = true;
	$author = $front instanceof WP_Post ? (int) $front->post_author : 0;

	add_action(
		'shutdown',
		static function () use ( $features, $signature, $author ) {
			mjb_theme_sync_feature_pages( $features, $signature, $author );
		}
	);
}

/**
 * Stored sync state.
 *
 * @return array{signature:string,slugs:string[]}
 */
function mjb_theme_feature_pages_state() {
	$state = get_option( 'mjb_theme_feature_pages', array() );

	return wp_parse_args(
		is_array( $state ) ? $state : array(),
		array(
			'signature' => '',
			'slugs'     => array(),
		)
	);
}

/**
 * Create the Features parent page and one child page per feature card.
 *
 * @param array  $features  Features keyed by slug.
 * @param string $signature Hash of the current card list.
 * @param int    $author    Author for new pages.
 */
function mjb_theme_sync_feature_pages( $features, $signature, $author ) {
	$state = mjb_theme_feature_pages_state();

	if ( $signature === $state['signature'] ) {
		return;
	}

	$pending = array_diff_key( $features, array_flip( (array) $state['slugs'] ) );

	// Record the run before inserting so a parallel request cannot duplicate pages.
	$state['signature'] = $signature;
	$state['slugs']     = array_values( array_unique( array_merge( (array) $state['slugs'], array_keys( $features ) ) ) );
	update_option( 'mjb_theme_feature_pages', $state, false );

	if ( empty( $pending ) ) {
		return;
	}

	$parent = get_page_by_path( 'features' );

	if ( $parent instanceof WP_Post ) {
		$parent_id = (int) $parent->ID;
	} else {
		$parent_id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => __( 'Features', 'modern-job-board-theme' ),
					'post_name'    => 'features',
					'post_author'  => $author,
					'post_excerpt' => __( 'Everything Modern Job Board does, feature by feature.', 'modern-job-board-theme' ),
					'post_content' => mjb_theme_features_index_blocks(),
				)
			),
			true
		);

		if ( is_wp_error( $parent_id ) || ! $parent_id ) {
			return;
		}
	}

	$order = 0;

	foreach ( $features as $slug => $feature ) {
		++$order;

		if ( ! isset( $pending[ $slug ] ) || get_page_by_path( 'features/' . $slug ) ) {
			continue;
		}

		wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_parent'  => $parent_id,
					'post_title'   => $feature['title'],
					'post_name'    => $slug,
					'post_excerpt' => $feature['description'],
					'post_content' => mjb_theme_feature_page_blocks( $slug, $feature['title'], $feature['description'] ),
					'post_author'  => $author,
					'menu_order'   => $order,
				)
			)
		);
	}
}
