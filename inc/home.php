<?php
/**
 * Home page: the sections added in 0.9.0-beta.169 (product tour, three steps,
 * closing call to action), the short features grid, where "Get Started Free"
 * goes, social sharing tags, and what Job Buddy says on the marketing pages.
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Where "Get Started Free" goes: the page that emails the free plugin
 * (inc/get-started.php). Links saved in pages and menus are updated by
 * mjb_theme_site_get_started_links().
 *
 * @return string
 */
function mjb_theme_get_started_url() {
	return (string) apply_filters( 'mjb_theme_get_started_url', home_url( '/get-started/' ) );
}

/**
 * Icon used by the home page sections (Lucide paths, as the plugin's icons).
 *
 * @param string $name Icon name.
 * @param int    $size Size in pixels.
 * @return string
 */
function mjb_theme_home_icon( $name, $size = 20 ) {
	$paths = array(
		'download'        => '<path d="M12 15V3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/>',
		'circle-check'    => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
		'inbox'           => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
		'layout-template' => '<rect width="18" height="7" x="3" y="3" rx="1"/><rect width="9" height="7" x="3" y="14" rx="1"/><rect width="5" height="7" x="16" y="14" rx="1"/>',
		'briefcase'       => '<rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
		'circle-help'     => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
		'chevron-down'    => '<path d="m6 9 6 6 6-6"/>',
		'search'          => '<path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/>',
		'star'            => '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
		'calendar'        => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
		'dashboard'       => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
		'pause'           => '<rect x="14" y="3" width="5" height="18" rx="1"/><rect x="5" y="3" width="5" height="18" rx="1"/>',
		'play'            => '<path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/>',
		'arrow-right'     => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
	);

	return isset( $paths[ $name ] ) ? '<svg xmlns="http://www.w3.org/2000/svg" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>' : '';
}

/* ---------- Page sections (saved in the page by mjb_theme_site_home_v2()) ---------- */

/**
 * A home page section as blocks, built like the page's other sections.
 *
 * @param string $class  Section classes.
 * @param string $anchor Anchor, or ''.
 * @param array  $header Eyebrow, heading and intro, or empty for none.
 * @param string $html   Custom HTML.
 * @return string
 */
function mjb_theme_home_section( $class, $anchor, $header, $html ) {
	$attrs = array(
		'className' => $class,
		'layout'    => array( 'type' => 'default' ),
		'tagName'   => 'section',
		'align'     => 'full',
	);

	if ( '' !== $anchor ) {
		$attrs['anchor'] = $anchor;
	}

	$body = "<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->\n";

	if ( $header ) {
		$body = "<!-- wp:group {\"className\":\"container\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group container\">\n"
			. "<!-- wp:group {\"className\":\"section-header reveal\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group section-header reveal\">\n"
			. "<!-- wp:paragraph {\"className\":\"eyebrow\"} -->\n<p class=\"eyebrow\">" . $header[0] . "</p>\n<!-- /wp:paragraph -->\n\n"
			. "<!-- wp:heading {\"level\":2} -->\n<h2 class=\"wp-block-heading\">" . $header[1] . "</h2>\n<!-- /wp:heading -->\n\n"
			. "<!-- wp:paragraph -->\n<p>" . $header[2] . "</p>\n<!-- /wp:paragraph -->\n"
			. "</div>\n<!-- /wp:group -->\n\n" . $body . "</div>\n<!-- /wp:group -->\n";
	}

	return '<!-- wp:group ' . serialize_block_attributes( $attrs ) . " -->\n<section class=\"wp-block-group alignfull " . $class . '"' . ( '' !== $anchor ? ' id="' . $anchor . '"' : '' ) . ">\n" . $body . "</section>\n<!-- /wp:group -->";
}

/**
 * A product screenshot in a browser frame.
 *
 * @param string $name  File in images/hero, without extension.
 * @param string $alt   What it shows.
 * @param bool   $first Whether it is at the top of the page (loaded at once).
 * @return string
 */
function mjb_theme_home_shot( $name, $alt, $first = false ) {
	// From the site root, so the page works the same on staging and a local copy.
	$src = wp_parse_url( get_template_directory_uri(), PHP_URL_PATH ) . '/images/hero/' . $name . '.webp';

	return '<div class="mjb-shot"><div class="mjb-shot__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="' . esc_attr( $src ) . '" alt="' . esc_attr( $alt ) . '" width="1920" height="1200" ' . ( $first ? 'fetchpriority="high"' : 'loading="lazy"' ) . ' decoding="async"></div>';
}

/**
 * The hero's film: real screens of the product in use, recorded from the
 * plugin with demo data (images/hero/product.mp4, 21 seconds, no sound). The
 * card beside it names each part; js/home.js plays it while it is on screen.
 *
 * @return string
 */
function mjb_theme_home_film() {
	$dir   = wp_parse_url( get_template_directory_uri(), PHP_URL_PATH ) . '/images/hero/';
	$parts = array(
		array( 0, 'search', 'Search as You Type', 'Jobs that match the role and the pay' ),
		array( 7.57, 'star', 'Rate and Shortlist', 'Every applicant in one list' ),
		array( 12.23, 'calendar', 'Invite to Interview', 'Candidates pick their own time' ),
		array( 17.3, 'dashboard', 'See Your Whole Board', 'Jobs, applications and views' ),
	);
	$notes = '';

	foreach ( $parts as $i => $part ) {
		$notes .= '<span class="mjb-hero-note__part' . ( $i ? '' : ' is-on' ) . '" data-mjb-from="' . $part[0] . '"><span class="feature-icon">' . mjb_theme_home_icon( $part[1], 20 ) . '</span><span><strong>' . $part[2] . '</strong>' . $part[3] . '</span></span>';
	}

	return '<div class="hero-visual mjb-hero-shot" data-mjb-film><div class="reveal delay-2"><div class="mjb-shot"><div class="mjb-shot__bar"><i></i><i></i><i></i><button type="button" class="mjb-film__toggle" aria-label="Play the film" hidden><span class="mjb-film__pause">' . mjb_theme_home_icon( 'pause', 14 ) . '</span><span class="mjb-film__play">' . mjb_theme_home_icon( 'play', 14 ) . '</span></button></div>'
		. '<video muted loop playsinline preload="none" width="1280" height="800" poster="' . esc_attr( $dir ) . 'product.webp" aria-label="The product in use: a job search by role and pay, a recruiter rating, shortlisting and inviting a candidate, and the board owner\'s dashboard"><source src="' . esc_attr( $dir ) . 'product.mp4" type="video/mp4"></video></div></div>
<div class="mjb-hero-note reveal delay-3" aria-hidden="true">' . $notes . '</div></div>';
}

/**
 * The home page's rebuilt and new sections, by name.
 *
 * @return string[]
 */
function mjb_theme_home_sections() {
	$start = '/get-started/';
	$tick  = mjb_theme_home_icon( 'circle-check', 18 );
	$arrow = mjb_theme_home_icon( 'arrow-right', 16 );
	$out   = array();

	$out['hero'] = mjb_theme_home_section(
		'hero section',
		'',
		array(),
		'<div class="container hero-grid">
<div class="hero-content">
<div class="reveal"><div class="badge"><span class="badge-dot"></span> Free WordPress Plugin</div></div>
<div class="reveal delay-1"><h1 class="hero-title">The Free Job Board Plugin <span class="italic-highlight">for WordPress</span></h1></div>
<div class="reveal delay-2"><p class="hero-text">Run a professional job board on your own site, with no limit on jobs. Employers post, candidates apply, and your data stays on your server.</p></div>
<div class="reveal delay-3"><div class="hero-actions"><a href="' . $start . '" class="btn btn-primary btn-lg">' . mjb_theme_home_icon( 'download', 18 ) . ' Get Started Free</a><a href="/jobs/" class="btn btn-outline btn-lg" target="_blank" rel="noopener noreferrer">See the Live Demo ' . $arrow . '</a></div>
<ul class="mjb-trust"><li>' . $tick . 'Unlimited jobs</li><li>' . $tick . 'GPL licensed</li><li>' . $tick . 'No monthly fee</li></ul></div>
</div>
' . mjb_theme_home_film() . '
</div>'
	);

	$stats = '';

	foreach ( array( array( 'Unlimited', 'Jobs in the free plugin' ), array( 'Your Server', 'Listings, applications and [mjb_doc plural]' ), array( '0%', 'Commission on paid listings' ), array( '16+', 'Blocks &amp; shortcodes' ) ) as $i => $stat ) {
		$stats .= '<div class="stat-block reveal' . ( $i ? ' delay-' . $i : '' ) . '"><h3>' . $stat[0] . '</h3>' . "\n<p>" . $stat[1] . "</p></div>\n";
	}

	$out['stats'] = mjb_theme_home_section( 'section stats-section', '', array(), '<div class="container stats-grid">' . trim( $stats ) . '</div>' );

	$sides = array(
		'seekers'    => array(
			'label' => 'Job Seekers',
			'shot'  => array( 'tour-seekers', 'Jobs filtered by pay, with a box to get new matches by email' ),
			'title' => 'The Right Job, Without the Digging',
			'text'  => 'Job seekers search as they type, filter by pay, and let new matches come to them by email.',
			'ticks' => array( 'Title, company, location and pay search', 'Saved jobs and daily or weekly alerts', 'Every application, and where it is now' ),
			'link'  => array( '/features/predictive-search-pretty-urls/', 'See Job Search' ),
		),
		'recruiters' => array(
			'label' => 'Recruiters',
			'shot'  => array( 'tour-recruiters', 'A recruiter\'s applications with the status of each candidate' ),
			'title' => 'From New to Hired in One Place',
			'text'  => 'Recruiters post jobs and work through applicants from their own dashboard, without ever seeing wp-admin.',
			'ticks' => array( 'Stages, ratings and private notes', 'Screening questions with follow-ups', 'Interview invites with a booking link' ),
			'link'  => array( '/features/hiring-pipeline/', 'See the Hiring Pipeline' ),
		),
		'owners'     => array(
			'label' => 'Board Owners',
			'shot'  => array( 'tour-owners', 'The board owner\'s dashboard: jobs, applications, views and board health' ),
			'title' => 'Your Whole Board at a Glance',
			'text'  => 'See what is live, what needs attention and how jobs perform, all inside your own WordPress admin.',
			'ticks' => array( 'Jobs, applications and views over time', 'A board health check with next steps', 'Settings, emails and pages in one console' ),
			'link'  => array( '/features/admin-dashboard-jobs-console/', 'See the Admin Dashboard' ),
		),
	);
	$tabs   = '';
	$panels = '';

	foreach ( $sides as $key => $side ) {
		$on      = 'recruiters' === $key;
		$tabs   .= '<button type="button" role="tab" id="tour-tab-' . $key . '" aria-controls="tour-' . $key . '" aria-selected="' . ( $on ? 'true' : 'false' ) . '"' . ( $on ? '' : ' tabindex="-1"' ) . ' class="mjb-ffilter__btn' . ( $on ? ' is-active' : '' ) . '">' . $side['label'] . '</button>';
		$panels .= "\n" . '<div class="mjb-tour__panel" role="tabpanel" id="tour-' . $key . '" aria-labelledby="tour-tab-' . $key . '"' . ( $on ? '' : ' hidden' ) . '>' . mjb_theme_home_shot( $side['shot'][0], $side['shot'][1] )
			. '<div class="mjb-tour__text"><h3>' . $side['title'] . '</h3><p>' . $side['text'] . '</p><ul class="mjb-tour__ticks"><li>' . $tick . implode( '</li><li>' . $tick, $side['ticks'] ) . '</li></ul><a class="btn btn-outline btn-sm" href="' . $side['link'][0] . '">' . $side['link'][1] . $arrow . '</a></div></div>';
	}

	$out['tour'] = mjb_theme_home_section(
		'section bg-neutral',
		'tour',
		array( 'Product tour', 'See It Working', 'The real product, not an illustration. Pick a side of the board.' ),
		'<div class="mjb-tour" data-mjb-tour><div class="mjb-ffilter mjb-tour__tabs" role="tablist" aria-label="Product tour">' . $tabs . '</div>' . $panels . '</div>'
	);

	$steps = '';

	foreach ( array( array( 'download', 'Install the Plugin', 'Upload the zip under Plugins → Add Plugin, then activate it.' ), array( 'layout-template', 'Get Your Pages', 'They are ready when you activate: jobs page, job form, dashboards and sign-up.' ), array( 'briefcase', 'Start Posting', 'Add jobs yourself, or open the board to employers.' ) ) as $i => $step ) {
		$steps .= '<li class="feature-card reveal' . ( $i ? ' delay-' . $i : '' ) . '"><div class="feature-icon">' . mjb_theme_home_icon( $step[0], 24 ) . '</div><h3>' . ( $i + 1 ) . '. ' . $step[1] . '</h3><p class="feature-summary">' . $step[2] . '</p></li>';
	}

	$out['steps'] = mjb_theme_home_section( 'section', 'how-it-works', array( 'How it works', 'Live in Three Steps', 'No developer needed.' ), '<ol class="mjb-steps">' . $steps . '</ol>' );

	$business = ' <span class="mjb-fbadge mjb-fbadge--business">Business</span>';

	$out['developers'] = mjb_theme_home_section(
		'section bg-white',
		'developers',
		array( 'Developers', 'Built for Extensibility', 'A REST API, feeds, webhooks and hooks for when you need them.' ),
		'<div class="dev-grid"><div class="dev-content"><div class="dev-item reveal"><h3>REST API' . $business . '</h3><p>Jobs, applications, analytics and candidate profiles over HTTPS, and an AI assistant for recruiters through MCP.</p></div>
<div class="dev-item reveal delay-1"><h3>Feeds &amp; Webhooks' . $business . '</h3><p>Syndicate jobs as XML, push jobs in from an ATS, and send signed webhooks with a retry queue.</p></div>
<div class="dev-item reveal delay-2"><h3>Actions &amp; Filters</h3><p>Change queries, forms and emails without editing the plugin.</p></div>
<a class="btn btn-outline btn-sm" href="/docs/topic/rest-api/">Developer Docs' . $arrow . '</a></div>
<div class="dev-code reveal delay-2"><div class="code-window"><div class="window-controls"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div>
<pre><code><span class="comment">// Public job search</span>
GET /wp-json/mjb/v1/jobs

[
  {
    <span class="key">"id"</span>: <span class="number">123</span>,
    <span class="key">"title"</span>: <span class="string">"Senior Developer"</span>,
    <span class="key">"company"</span>: <span class="string">"Acme Inc"</span>,
    <span class="key">"location"</span>: <span class="string">"Remote"</span>
  }
]</code></pre></div></div></div>'
	);

	$out['cta'] = mjb_theme_home_section(
		'section mjb-home-cta',
		'',
		array(),
		'<div class="container"><div class="mjb-fband"><span class="mjb-fband__icon" aria-hidden="true">' . mjb_theme_home_icon( 'briefcase', 26 ) . '</span><div class="mjb-fband__text"><strong>Put your job board live today.</strong><span class="mjb-fband__sub">Free, with unlimited jobs, on your own WordPress site.</span></div><a class="btn btn-white mjb-fband__btn" href="' . $start . '">Get Started Free' . $arrow . '</a></div></div>'
	);

	return $out;
}

/**
 * The home page's content in its new shape. Feature cards, the comparison
 * table, prices, plan lists and the FAQ are kept from the page itself.
 *
 * @param string $content Current content ("\n" line ends).
 * @return string|WP_Error New content, or why nothing was changed.
 */
function mjb_theme_home_v2_content( $content ) {
	$names = array( 'hero', 'stats', 'features', 'comparison', 'developers', 'pricing', 'faq' );
	$marks = array( '"hero section"', '"section stats-section"', '"anchor":"features"', '"anchor":"comparison"', '"anchor":"developers"', '"anchor":"pricing"', '"anchor":"faq"' );

	if ( ! preg_match_all( '/<!-- wp:group \{[^\n]*"tagName":"section"[^\n]*\} -->/', $content, $found, PREG_OFFSET_CAPTURE ) || 7 !== count( $found[0] ) || 0 !== $found[0][0][1] ) {
		return new WP_Error( 'sections', 'unexpected sections' );
	}

	$old = array();

	foreach ( $names as $i => $name ) {
		if ( false === strpos( $found[0][ $i ][0], $marks[ $i ] ) ) {
			return new WP_Error( 'sections', 'unexpected ' . $name );
		}

		$from         = $found[0][ $i ][1];
		$old[ $name ] = isset( $found[0][ $i + 1 ] ) ? substr( $content, $from, $found[0][ $i + 1 ][1] - $from ) : substr( $content, $from );
	}

	$changes = array(
		'features'   => array(
			'#<p>From predictive search and private .*?</p>#s' => '<p>Start with the essentials. The rest are one click away.</p>',
		),
		'comparison' => array(
			'#Cost Model#'        => 'Cost',
			'#Freemium license#i' => 'Free, with optional yearly plans',
		),
		'pricing'    => array(
			'#<p>Install the free plugin on your WordPress site and add .*?</p>#s' => '<p>Install the free plugin, then add Pro or Business when you want to earn from your board or connect it to other systems. Or choose Complete Site and we’ll build it for you. GPL licensed.</p>',
			'#Testing the waters#'                      => 'A complete job board',
			'#Monetizing your board#'                   => 'Earn from your board',
			'#Integrations at scale#'                   => 'Connect other systems',
			'#I just want a working job board site#'    => 'We build it for you',
			'#Critical SEO#'                            => 'Google for Jobs markup',
			'#Powerful security#'                       => 'Spam and upload protection',
			'#href="/docs/"(\s+class="btn btn-outline btn-block">Get Started Free)#' => 'href="/get-started/"$1',
		),
	);

	foreach ( $changes as $name => $pairs ) {
		foreach ( $pairs as $pattern => $new ) {
			$old[ $name ] = preg_replace( $pattern, $new, $old[ $name ], -1, $count );

			if ( 1 !== $count ) {
				return new WP_Error( 'text', $name . ': ' . $count . ' of ' . $pattern );
			}
		}
	}

	$new = mjb_theme_home_sections();

	return implode( '', array_map( 'trim', array( $new['hero'], $new['stats'], $new['tour'], $new['steps'], $old['features'], $old['comparison'], $old['pricing'], $new['developers'], $old['faq'], $new['cta'] ) ) );
}

/* ---------- Features grid: the essentials first ---------- */

/**
 * Whether a home page card waits behind "Show All Features".
 *
 * @param string $slug Feature slug.
 * @return bool
 */
function mjb_theme_home_card_is_extra( $slug ) {
	$first = (array) apply_filters( 'mjb_theme_home_first_features', array( 'frontend-job-submission', 'predictive-search-pretty-urls', 'pay-transparency', 'hiring-pipeline', 'private-resumes-cvs', MJB_THEME_SEO_PAGE ) );

	return ! in_array( $slug, $first, true );
}

/**
 * The button under the home page's features grid.
 *
 * @param int $total Number of features.
 * @return string
 */
function mjb_theme_home_more_button( $total ) {
	/* translators: %d: number of features */
	$more = sprintf( __( 'Show All %d Features', 'modern-job-board-theme' ), (int) $total );
	$less = __( 'Show Fewer Features', 'modern-job-board-theme' );

	return '<div class="mjb-fmore"><button type="button" class="btn btn-outline btn-lg" aria-expanded="false" data-mjb-more="' . esc_attr( $more ) . '" data-mjb-less="' . esc_attr( $less ) . '"><span>' . esc_html( $more ) . '</span>' . mjb_theme_home_icon( 'chevron-down', 18 ) . '</button></div>';
}

/**
 * Without JavaScript every card and tour panel shows.
 */
function mjb_theme_home_noscript() {
	if ( is_front_page() ) {
		echo '<noscript><style>.features-grid.is-short .mjb-fcard--extra{display:flex!important}.mjb-fmore,.mjb-tour__tabs{display:none!important}.mjb-tour__panel[hidden]{display:grid!important;margin-top:2rem}</style></noscript>' . "\n";
	}
}
add_action( 'wp_head', 'mjb_theme_home_noscript', 30 );

/* ---------- Social sharing ---------- */

/**
 * Open Graph and Twitter card tags, unless an SEO plugin writes them.
 */
function mjb_theme_social_tags() {
	if ( ! is_singular() || mjb_theme_has_seo_plugin() ) {
		return;
	}

	$post  = get_queried_object();
	$title = html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' );
	$text  = mjb_theme_meta_text( $post );
	$image = array( get_template_directory_uri() . '/images/mjb-share.jpg', 1200, 630 );
	$thumb = $post instanceof WP_Post && has_post_thumbnail( $post ) ? wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'large' ) : false;

	if ( $thumb ) {
		$image = array( $thumb[0], (int) $thumb[1], (int) $thumb[2] );
	}

	$tags = array(
		'og:type'         => is_singular( 'post' ) ? 'article' : 'website',
		'og:site_name'    => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ),
		'og:title'        => $title,
		'og:description'  => $text,
		'og:url'          => (string) wp_get_canonical_url( $post ),
		'og:image'        => $image[0],
		'og:image:width'  => $image[1],
		'og:image:height' => $image[2],
	);

	foreach ( array_filter( $tags ) as $property => $value ) {
		echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $value ) . '">' . "\n";
	}

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'mjb_theme_social_tags', 2 );

/* ---------- Job Buddy on the marketing pages ---------- */

/**
 * On the marketing pages Job Buddy greets people choosing a plugin, not job
 * seekers. A pop-up message written in Job Buddy's settings is kept.
 *
 * @param string $text Greeting.
 * @return string
 */
function mjb_theme_job_buddy_greeting( $text ) {
	if ( mjb_theme_is_demo() || '' !== trim( (string) get_option( 'mjb_job_buddy_bubble', '' ) ) || ! class_exists( 'MJB_Job_Buddy' ) ) {
		return $text;
	}

	return MJB_Job_Buddy::personalise(
		/* translators: %s: assistant name. Keep {first_name|there}. */
		sprintf( __( 'Hi {first_name|there}! I’m %s. Questions about the plugin, its features or the plans? Ask me.', 'modern-job-board-theme' ), MJB_Job_Buddy::name() )
	);
}
add_filter( 'mjb_job_buddy_greeting', 'mjb_theme_job_buddy_greeting' );

/**
 * What Job Buddy knows about the plugin itself. Keep the prices as on the
 * home page.
 *
 * @param array $topics Topics.
 * @return array
 */
function mjb_theme_job_buddy_topics( $topics ) {
	$topics['product'] = array(
		'title' => 'Modern Job Board, the WordPress plugin this website offers',
		'words' => array( 'plugin', 'wordpress', 'modern job board', 'install', 'pro', 'business', 'licen', 'gpl', 'free', 'cost', 'price', 'pricing', 'how much', 'plan', 'subscription', 'refund', 'saas', 'complete site', 'set up', 'setup', 'own job board', 'my site', 'my website', 'developer', 'api', 'webhook', 'xml', 'woocommerce', 'theme', 'gutenberg', 'block', 'features', 'demo', 'monetiz', 'monetis' ),
		'lines' => array(
			'Modern Job Board is a WordPress plugin for running a job board on your own site. This website presents it, and the jobs, companies and recruiters here are its live demo.',
			'The free plugin costs nothing and has no limit on jobs. It includes predictive search with a pay filter, recruiter and candidate dashboards, a hiring pipeline with notes, screening questions and interview invitations, private CV storage, job alerts, a jobs map, analytics and Google for Jobs markup.',
			'Pro is $149 a year and adds paid job posts through WooCommerce, custom fields, import and export, AI CV review and a job writer, Job Buddy and email support.',
			'Business is $299 a year and adds everything in Pro plus REST APIs, an XML feed, webhooks, the AI assistant for recruiters, recruiter teams and priority support.',
			'Complete Site is a job board built and set up for you, for $1,199 to $1,999, including one year of Business, then $299 a year.',
			'Modern Job Board takes no commission on paid job posts. Listings, applications and CVs stay on the site owner\'s own server.',
			'To get the free plugin, use "Get Started Free" at the top of the page: enter an email address and the download link arrives by email. Prices are under Pricing on the home page, and the Contact page is for any other question about buying.',
			'These are the plugin\'s own prices. They are not what an employer pays to post a job on the demo board.',
		),
	);

	return $topics;
}
add_filter( 'mjb_job_buddy_topics', 'mjb_theme_job_buddy_topics' );

/**
 * Questions about the plugin are on topic for this website's Job Buddy.
 *
 * @param string $prompt System prompt.
 * @return string
 */
function mjb_theme_job_buddy_prompt( $prompt ) {
	return $prompt . "\n" . '9. This website also presents Modern Job Board, the WordPress plugin the board runs on. Questions about the plugin, its features, plans, prices or installing it are on topic: answer them only from "Modern Job Board, the WordPress plugin this website offers", set "job_search" to false and leave "jobs" empty.';
}
add_filter( 'mjb_job_buddy_system_prompt', 'mjb_theme_job_buddy_prompt' );
