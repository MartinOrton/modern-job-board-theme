<?php
/**
 * Search engines and AI assistants on the marketing pages: product and
 * company structured data, docs topic descriptions, and the one-time steps
 * that added the Pricing and Compare pages and the "SEO, AEO & GEO" wording
 * (0.9.0-beta.175).
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The plans with a fixed price, in US dollars a year. The same prices are in
 * inc/pages/pricing.html, on the home page and in Job Buddy's topics
 * (inc/home.php).
 *
 * @return array name => price.
 */
function mjb_theme_plan_prices() {
	return array(
		'Free'     => 0,
		'Pro'      => 149,
		'Business' => 299,
	);
}

/**
 * Structured data for the product and the company behind it, on the home,
 * Pricing and Compare pages.
 */
function mjb_theme_product_schema() {
	if ( ! is_front_page() && ! is_page( array( 'pricing', 'compare' ) ) ) {
		return;
	}

	$home   = home_url( '/' );
	$offers = array();

	foreach ( mjb_theme_plan_prices() as $name => $price ) {
		$offers[] = array(
			'@type'         => 'Offer',
			'name'          => $name,
			'price'         => (string) $price,
			'priceCurrency' => 'USD',
			'url'           => home_url( '/pricing/' ),
		) + ( $price ? array(
			'priceSpecification' => array(
				'@type'             => 'UnitPriceSpecification',
				'price'             => (string) $price,
				'priceCurrency'     => 'USD',
				'billingDuration'   => 1,
				'unitCode'          => 'ANN',
			),
		) : array() );
	}

	$graph = array(
		array(
			'@type'              => 'Organization',
			'@id'                => $home . '#organization',
			'name'               => 'Modern Job Board',
			'url'                => $home,
			'logo'               => get_template_directory_uri() . '/images/mjb-share.jpg',
			'parentOrganization' => array(
				'@type' => 'Organization',
				'name'  => '4Mation Digital',
				'url'   => 'https://4mation.digital/',
			),
		),
		array(
			'@type'               => 'SoftwareApplication',
			'@id'                 => $home . '#software',
			'name'                => 'Modern Job Board',
			'description'         => __( 'A job board plugin for WordPress: job posting, search, recruiter and candidate accounts, job alerts and private CVs on your own site.', 'modern-job-board-theme' ),
			'url'                 => $home,
			'image'               => get_template_directory_uri() . '/images/mjb-share.jpg',
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'WordPress',
			'publisher'           => array( '@id' => $home . '#organization' ),
			'offers'              => $offers,
		),
	);

	if ( is_front_page() ) {
		$graph[] = array(
			'@type'     => 'WebSite',
			'@id'       => $home . '#website',
			'name'      => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ),
			'url'       => $home,
			'publisher' => array( '@id' => $home . '#organization' ),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-encoded.
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	) . "</script>\n";
}
add_action( 'wp_head', 'mjb_theme_product_schema', 20 );

/**
 * Browser and search result titles that say what the plan pages hold, instead
 * of "Modern Job Board Pricing – Modern Job Board".
 *
 * @param array $parts Title parts.
 * @return array
 */
function mjb_theme_plan_page_titles( $parts ) {
	if ( is_page( 'pricing' ) ) {
		$parts['title'] = __( 'Pricing and Plans', 'modern-job-board-theme' );
	} elseif ( is_page( 'compare' ) ) {
		$parts['title'] = __( 'Job Board Software Compared: Plugin, Hosted or Custom', 'modern-job-board-theme' );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'mjb_theme_plan_page_titles' );

/**
 * Docs topic pages: a description and a canonical link, which WordPress only
 * writes for single pages.
 */
function mjb_theme_topic_meta() {
	if ( ! is_tax( MJB_THEME_KB_TOPIC ) || is_paged() || mjb_theme_has_seo_plugin() ) {
		return;
	}

	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) term_description() ) ) );
	$link = get_term_link( get_queried_object() );

	if ( '' !== $text ) {
		echo '<meta name="description" content="' . esc_attr( $text ) . '">' . "\n";
	}

	if ( ! is_wp_error( $link ) ) {
		echo '<link rel="canonical" href="' . esc_url( $link ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'mjb_theme_topic_meta', 1 );

/* ---------- One-time steps (called from mjb_theme_site_setup()) ---------- */

/**
 * Menu links and links saved in pages go to the Pricing and Compare pages
 * instead of the home page's sections. The home page keeps its own section
 * links.
 *
 * @return string
 */
function mjb_theme_site_plan_page_links() {
	$pages = array();

	foreach ( array( 'pricing' => 'pricing', 'comparison' => 'compare' ) as $section => $slug ) {
		$page = get_page_by_path( $slug );

		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			$pages[ $section ] = '/' . $slug . '/';
		}
	}

	if ( ! $pages ) {
		return 'no-pages';
	}

	$menu = 0;
	$done = 0;

	foreach ( get_posts(
		array(
			'post_type'   => 'nav_menu_item',
			'post_status' => 'any',
			'numberposts' => -1,
		)
	) as $item ) {
		$url = (string) get_post_meta( $item->ID, '_menu_item_url', true );

		foreach ( $pages as $section => $path ) {
			if ( preg_match( '~^(?:https?://[^/]+)?/?#' . $section . '$~', $url ) ) {
				update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( home_url( $path ) ) );
				++$menu;
			}
		}
	}

	$front = (int) get_option( 'page_on_front' );

	foreach ( get_posts(
		array(
			'post_type'   => array( 'page', 'wp_block', MJB_THEME_KB ),
			'post_status' => array( 'publish', 'draft', 'private' ),
			'numberposts' => -1,
			'exclude'     => array( $front ),
		)
	) as $post ) {
		$content = $post->post_content;

		foreach ( $pages as $section => $path ) {
			$content = preg_replace( '~(\bhref=")(?:https?://[^/"]+)?/#' . $section . '"~', '${1}' . esc_url( home_url( $path ) ) . '"', $content );
		}

		if ( is_string( $content ) && $content !== $post->post_content && 'private-cvs' !== $post->post_name ) {
			mjb_theme_site_save_content( $post->ID, $content );
			++$done;
		}
	}

	return 'menu:' . $menu . ' pages:' . $done;
}

/** Slug of the "SEO, AEO & GEO Ready" page, under /features/. It was seo-ready. */
const MJB_THEME_SEO_PAGE = 'seo-aeo-geo-ready';

/**
 * @param string $slug A feature page's slug.
 * @return string The same, with the old SEO slug brought up to date.
 */
function mjb_theme_seo_page_slug( $slug ) {
	return 'seo-ready' === $slug ? MJB_THEME_SEO_PAGE : $slug;
}

/**
 * Renames the SEO page and updates every link to it: pages, docs, saved menus.
 *
 * @return string What happened, for the set-up log.
 */
function mjb_theme_site_seo_page_slug() {
	global $wpdb;

	$page = get_page_by_path( 'features/seo-ready' );

	if ( ! $page instanceof WP_Post ) {
		return 'no-page';
	}

	if ( get_page_by_path( 'features/' . MJB_THEME_SEO_PAGE ) ) {
		return 'taken';
	}

	wp_update_post(
		array(
			'ID'        => $page->ID,
			'post_name' => MJB_THEME_SEO_PAGE,
		)
	);

	$old   = '/features/seo-ready';
	$new   = '/features/' . MJB_THEME_SEO_PAGE;
	$like  = '%' . $wpdb->esc_like( $old ) . '%';
	$ids   = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_content LIKE %s AND post_type <> 'revision'", $like ) );
	$items = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM $wpdb->postmeta WHERE meta_key = '_menu_item_url' AND meta_value LIKE %s", $like ) );

	foreach ( $ids as $id ) {
		mjb_theme_site_save_content( (int) $id, str_replace( $old, $new, get_post( (int) $id )->post_content ) );
	}

	foreach ( $items as $item ) {
		update_post_meta( (int) $item->post_id, '_menu_item_url', str_replace( $old, $new, $item->meta_value ) );
	}

	// The saved list of feature cards, which menus and the features grid use.
	$cards = get_option( 'mjb_theme_feature_cards' );
	$state = get_option( 'mjb_theme_feature_pages' );

	if ( is_array( $cards ) ) {
		foreach ( $cards as $i => $card ) {
			$cards[ $i ]['slug'] = mjb_theme_seo_page_slug( $card['slug'] );
		}
		update_option( 'mjb_theme_feature_cards', $cards );
	}

	if ( ! empty( $state['slugs'] ) ) {
		$state['slugs'] = array_map( 'mjb_theme_seo_page_slug', $state['slugs'] );
		update_option( 'mjb_theme_feature_pages', $state, false );
	}

	return 'renamed ' . $page->ID . ', links in ' . implode( ',', $ids ) . ', menu ' . count( $items );
}

/**
 * The old address goes on working. WordPress only does this for posts.
 */
function mjb_theme_seo_page_redirect() {
	if ( is_404() && isset( $_SERVER['REQUEST_URI'] ) && preg_match( '#/features/seo-ready/?(\?.*)?$#', esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), $m ) ) {
		wp_safe_redirect( home_url( '/features/' . MJB_THEME_SEO_PAGE . '/' . ( isset( $m[1] ) ? $m[1] : '' ) ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'mjb_theme_seo_page_redirect', 5 );

/**
 * Compare page: a tick on every Modern Job Board answer.
 *
 * @return string
 */
function mjb_theme_site_compare_ticks() {
	$tick  = '<svg class="mjb-icon mjb-icon--circle-check" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg> ';
	$cell  = '<div class="col mjb highlight">';
	$pairs = array();

	foreach ( array( 'Often the same day', 'You look after WordPress' ) as $answer ) {
		$pairs[] = array( $cell . $answer, $cell . $tick . $answer );
	}

	return 'compare ' . mjb_theme_site_replace_in( get_page_by_path( 'compare' ), $pairs );
}

/**
 * Compare page: the hosting answer says what you gain, not the work.
 *
 * @return string
 */
function mjb_theme_site_compare_hosting() {
	return 'compare ' . mjb_theme_site_replace_in( get_page_by_path( 'compare' ), array( array( 'You look after WordPress', 'You choose the host and when to update' ) ) );
}

/**
 * Compare and Pricing pages: the feature pages' hero, with its illustration.
 *
 * @return string
 */
function mjb_theme_site_plan_heroes() {
	$done = array();

	foreach ( array( 'compare', 'pricing' ) as $slug ) {
		$page = get_page_by_path( $slug );

		if ( ! $page instanceof WP_Post || false !== strpos( $page->post_content, 'mjb-feature-hero' ) ) {
			continue;
		}

		mjb_theme_site_save_content( $page->ID, mjb_theme_feature_hero_blocks( $slug, $page->post_title ) . "\n\n" . $page->post_content );
		$done[] = $slug;
	}

	return 'heroes ' . implode( ',', $done );
}

/**
 * Docs: a remote job names the places candidates can work from
 * (Modern Job Board 0.9.0-beta.296).
 *
 * @return string What happened, for the set-up log.
 */
function mjb_theme_site_remote_places_docs() {
	return 'google ' . mjb_theme_site_replace_in(
		get_page_by_path( 'seo-and-google-for-jobs', OBJECT, MJB_THEME_KB ),
		array(
			array(
				'<li>If you list remote jobs, fill in <strong>Countries remote candidates can work from</strong>. Google needs at least one country for a remote job. A job that has a country of its own uses that instead.</li>',
				'<li>For a remote job, set <strong>Workplace</strong> to <strong>Remote</strong> and fill in <strong>Where can candidates work from?</strong> with cities, regions or countries. Recruiters see the same field when they post a job. Google needs at least one country for a remote job, or a place in one. A city goes to Google as its region, because Google only takes regions and countries.</li>',
			),
		)
	) . ', posting ' . mjb_theme_site_replace_in(
		get_page_by_path( 'posting-and-managing-jobs', OBJECT, MJB_THEME_KB ),
		array(
			array(
				'<strong>Location &amp; pay</strong>,',
				'<strong>Location &amp; pay</strong> (a remote job can also name the cities, regions or countries candidates can work from),',
			),
		)
	);
}

/**
 * License & Refund Policy: licenses renew automatically, and paid features
 * switch off when one expires, as set in Freemius and said in the docs.
 *
 * @return string
 */
function mjb_theme_site_renewal_policy() {
	return 'policy ' . mjb_theme_site_replace_in(
		get_page_by_path( 'license-refund-policy' ),
		array(
			array(
				'Licenses do not renew automatically. Renew before the end of your term to keep receiving updates and support. Renewals are charged at the price shown when you renew.',
				'Licenses renew automatically each year, using the payment method you bought with. You can turn renewal off at any time from <a href="{{home}}/account/">your account</a>. Your license then keeps working until the end of the term you paid for.',
			),
			array(
				'<strong>If you do not renew,</strong> your site keeps working, including the paid features you activated. You stop receiving updates, new features and support until you renew.',
				'<strong>If your license expires,</strong> the Pro and Business features switch off, and updates and support stop. The free board keeps working, with all your jobs, companies and candidates. Your paid settings and data are kept, so the features come back as you left them when you renew.',
			),
		)
	) . ', plans ' . mjb_theme_site_replace_in(
		get_page_by_path( 'plans-and-license-keys', OBJECT, MJB_THEME_KB ),
		array(
			array( '>pricing section</a>. Licensing terms', '>Pricing page</a>. Licensing terms' ),
			array( 'If a license expires, or you deactivate', 'Licenses renew automatically each year unless you turn renewal off. If a license expires, or you deactivate' ),
		)
	);
}

/**
 * The policy's date, whichever one it had.
 *
 * @return string
 */
function mjb_theme_site_policy_date() {
	$page = get_page_by_path( 'license-refund-policy' );
	$new  = $page instanceof WP_Post ? preg_replace( '/Last updated: \d{1,2} [A-Z][a-z]+ \d{4}/', 'Last updated: 23 December 2026', $page->post_content, 1 ) : '';

	if ( ! $new || $new === $page->post_content ) {
		return 'unchanged';
	}

	mjb_theme_site_save_content( $page->ID, $new );

	return 'updated';
}

/**
 * "SEO" in the saved pages, docs and menus becomes "SEO, AEO and GEO", with
 * what changed in the product since they were written.
 *
 * @return string
 */
function mjb_theme_site_seo_wording() {
	$name  = 'SEO, AEO & GEO Ready';
	$done  = 0;
	$pairs = array(
		// Feature cards (home and Features pages).
		'~(<h3\b[^>]*>\s*)SEO Ready(\s*</h3>)~'         => '$1SEO, AEO &amp; GEO Ready$2',
		'~(aria-label="Learn more about )SEO Ready"~'   => '$1SEO, AEO &amp; GEO Ready"',
		'~Get your jobs seen in Google for Jobs\.~'     => 'Make your jobs ready for Google and AI answers.',
		'~Google for Jobs field mapper(</li>)~'         => 'A title and description for every job list$1',
		// Feature page.
		'~What does Modern Job Board do for SEO\?~'     => 'What does Modern Job Board do for SEO, AEO and GEO?',
		'~(base salary currency, value and unit\.</p>\s*<!-- /wp:paragraph -->)~' => '$1' . "\n\n" . mjb_theme_b_paragraph( 'Search engines and AI assistants such as ChatGPT read the same pages. Every job list, such as Engineering jobs in London, has its own title, description and address. Closed jobs drop out of the lists, and the pages are plain HTML that any crawler can read.' ),
		'~Category, city and company archives get clearer titles and meta descriptions\.~' => 'Each category, city, job type and company page gets its own title, description and canonical link.',
		'~(<h2\b[^>]*>)SEO questions(</h2>)~'           => '$1SEO, AEO and GEO questions$2',
		'~(<!-- wp:details \{"className":"mjb-fb-faq__item"\} -->\s*<details\b[^>]*>\s*<summary>What is JobPosting schema\?)~' => mjb_theme_seo_faq() . "\n\n" . '$1',
		'~Not for jobs: Modern Job Board adds the job markup and archive titles itself\.~' => 'Not for jobs: Modern Job Board adds the job markup, and the titles and descriptions of job lists, itself.',
		// Other pages.
		'~Why do pretty search URLs matter for SEO\?~'  => 'Why do pretty search URLs matter for SEO, AEO and GEO?',
		'~blocks, SEO and ~'                            => 'blocks, SEO, AEO and GEO, and ',
		// Docs.
		'~<strong>SEO for jobs</strong>~'               => '<strong>SEO, AEO and GEO for jobs</strong>',
		'~so listings are eligible for Google for Jobs\.~' => 'so listings are eligible for Google for Jobs, and job lists that search engines and AI assistants can read.',
		'~with search inside them, SEO\. No limit~'     => 'with search inside them, SEO, AEO and GEO. No limit',
		'~(seo-and-google-for-jobs/">)SEO and Google for Jobs~' => '$1SEO, AEO, GEO and Google for Jobs',
		'~The board also gives each job a readable URL built from its location and title, links each job to related jobs, and gives category, location and company pages clearer titles and meta descriptions\.</p>\s*<!-- /wp:paragraph -->~' => mjb_theme_seo_docs_section(),
		'~(<!-- /wp:list-item -->)(</ol>\s*<!-- /wp:list -->\s*<!-- wp:heading \{"anchor":"check-the-markup"\} -->)~' => '$1<!-- wp:list-item -->' . "\n" . '<li>If you list remote jobs, fill in <strong>Countries remote candidates can work from</strong>. Google needs at least one country for a remote job. A job that has a country of its own uses that instead.</li>' . "\n" . '<!-- /wp:list-item -->$2',
	);

	foreach ( get_posts(
		array(
			'post_type'   => array( 'page', MJB_THEME_KB ),
			'post_status' => array( 'publish', 'draft', 'private' ),
			'numberposts' => -1,
		)
	) as $post ) {
		$content = str_replace( "\r\n", "\n", $post->post_content );
		$new     = preg_replace( array_keys( $pairs ), array_values( $pairs ), $content );
		$fields  = array();

		if ( 'SEO Ready' === $post->post_title ) {
			$fields['post_title']   = $name;
			$fields['post_excerpt'] = 'Make your jobs ready for Google and AI answers: Google for Jobs markup on every job, and a clear title, description and address for every job list.';
		} elseif ( 'SEO and Google for Jobs' === $post->post_title ) {
			$fields['post_title'] = 'SEO, AEO, GEO and Google for Jobs';
		}

		if ( is_string( $new ) && ( $new !== $content || $fields ) ) {
			mjb_theme_site_save_content( $post->ID, $new, $fields );
			++$done;
		}
	}

	$menu = 0;

	foreach ( get_posts(
		array(
			'post_type'   => 'nav_menu_item',
			'post_status' => 'any',
			'numberposts' => -1,
			'title'       => 'SEO Ready',
		)
	) as $item ) {
		wp_update_post(
			array(
				'ID'         => $item->ID,
				'post_title' => $name,
			)
		);
		++$menu;
	}

	$topic = get_term_by( 'slug', 'running-your-board', MJB_THEME_KB_TOPIC );

	if ( $topic && 'alerts and SEO.' === substr( $topic->description, -15 ) ) {
		wp_update_term( $topic->term_id, MJB_THEME_KB_TOPIC, array( 'description' => substr( $topic->description, 0, -15 ) . 'alerts, and SEO, AEO and GEO.' ) );
	}

	return 'pages:' . $done . ' menu:' . $menu;
}

/**
 * Questions about AEO and GEO on the feature page, as blocks.
 *
 * @return string
 */
function mjb_theme_seo_faq() {
	return mjb_theme_b_details( 'What are AEO and GEO?', 'AEO (answer engine optimization) and GEO (generative engine optimization) mean making your pages easy for AI assistants and AI search to read and quote. Google treats both as part of SEO, so most of the work is the same: clear pages, accurate facts and good structure.' )
		. "\n\n" . mjb_theme_b_details( 'Will ChatGPT or Google’s AI answers show my jobs?', 'They can, but nobody can promise it: each assistant decides what it shows. Modern Job Board makes sure your jobs can be found and read. How complete your job posts are, and how well known your site is, matter just as much.' );
}

/**
 * What the board adds to job lists, for the docs article, as blocks.
 *
 * @return string
 */
function mjb_theme_seo_docs_section() {
	return 'Each job also has a readable URL built from its location and title, and links to related jobs.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"job-lists"} -->
<h2 id="job-lists" class="wp-block-heading">Job lists, search engines and AI assistants</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Search engines and AI assistants such as ChatGPT find jobs through your lists as well as your job pages. The board looks after these for you:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Each category, location, job type and company page has its own title, description and canonical link, such as <strong>Engineering jobs in London</strong>. To write your own description, fill in the <strong>Description</strong> of the category, location or job type.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Closed jobs leave the lists, and closed or filled jobs lose their structured data.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Keyword searches, empty lists, sign-in pages and dashboards are kept out of search results.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->';
}
