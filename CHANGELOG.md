# Changelog

Canonical version: `Version` in `style.css` and `MJB_THEME_VERSION` in `functions.php`.

## [0.9.0-beta.193] - 2026-12-26

### Fixed
- Terms of Use and License & Refund Policy show the company's registration number, address and email instead of blanks. No telephone number.

## [0.9.0-beta.192] - 2026-12-25

### Changed
- The REST API example shows the new job link (`/job/united-states/texas/austin/…`).

## [0.9.0-beta.191] - 2026-12-24

### Changed
- Settings → Email → APIs shows Sendy's own logo, in teal like Mailchimp's.

## [0.9.0-beta.190] - 2026-12-24

### Fixed
- People who subscribe again through Sendy's own link get their product updates back here within minutes. Sendy's rules don't run for that link, so the Subscribed page triggers a look-up, and there is a daily one.

## [0.9.0-beta.189] - 2026-12-24

### Added
- Unsubscribed and Subscribed pages (one-time step `mjb_theme_updates_pages_v1`), used by Sendy and by the unsubscribe link in the download email, with "Email switched off" and "Email switched on" illustrations.
- "Subscribe Again" on the Unsubscribed page works with one click, and people who come back through Sendy get product updates here again.

## [0.9.0-beta.188] - 2026-12-24

### Fixed
- Sendy showed "Not connected" while the list was still empty.

## [0.9.0-beta.187] - 2026-12-24

### Added
- Sendy: an "On unsubscribe" rule there can call `/wp-json/mjb-theme/v1/sendy`, so people who unsubscribe in a newsletter come off here within minutes. The daily check stays for bounces and complaints.

## [0.9.0-beta.186] - 2026-12-24

### Added
- Get Started: people who tick the updates box join a Sendy list (`inc/sendy.php`). Set it up under Settings → Email → APIs → Sendy. Unsubscribing on either side stops the updates on both.
- Privacy Policy: how product updates are sent (one-time step `mjb_theme_privacy_updates_v1`).

## [0.9.0-beta.185] - 2026-12-24

### Changed
- The call-to-action band ("Ready to run your own job board?", and the docs' "Can't find what you need?") uses the home page's plan band.

## [0.9.0-beta.184] - 2026-12-24

### Added
- Compare and Pricing pages have the feature pages' hero (one-time step `mjb_theme_plan_heroes_v1`), with a new "Comparison" illustration.

### Changed
- Hero illustrations start level with the intro under the title, on every page with this hero.

### Fixed
- Block buttons no longer take the plugin's `.mjb-btn` padding, which pushed them right of the text above.

## [0.9.0-beta.183] - 2026-12-24

### Changed
- Compare page: "You choose the host and when to update" replaces "You look after WordPress" (one-time step `mjb_theme_compare_hosting_v1`).

## [0.9.0-beta.182] - 2026-12-23

### Changed
- Compare page: every Modern Job Board answer has a tick (one-time step `mjb_theme_compare_ticks_v1`).

## [0.9.0-beta.181] - 2026-12-23

### Changed
- Compare page: the table is left-aligned, and ticks sit on the first line when the text wraps. Same for the home page's table on phones.

## [0.9.0-beta.180] - 2026-12-23

### Changed
- Home page: the text under the stats is the same size as the hero's subtext.

## [0.9.0-beta.179] - 2026-12-23

### Changed
- The "SEO, AEO & GEO Ready" page is at `/features/seo-aeo-geo-ready/` (was `/features/seo-ready/`, which redirects). One-time step `mjb_theme_seo_page_slug_v1` renames it and updates links and menus.

## [0.9.0-beta.178] - 2026-12-23

### Added
- Demo board: remote demo jobs say where candidates can work from (one-time step `mjb_theme_demo_remote_places_v1`).

## [0.9.0-beta.177] - 2026-12-23

### Changed
- Docs: how to say where candidates for a remote job can work from (one-time step `mjb_theme_remote_places_docs_v1`).

## [0.9.0-beta.176] - 2026-12-23

### Fixed
- License & Refund Policy: "Last updated" shows the date of the renewal change.

## [0.9.0-beta.175] - 2026-12-23

### Added
- Pricing (`/pricing/`) and Compare (`/compare/`) pages, and the menu, footer and page links to them. The home page keeps its own sections.
- Product and company structured data on the home, Pricing and Compare pages, FAQ data on the home page, and a description and canonical link on docs topic pages (`inc/seo.php`).
- "SEO, AEO & GEO Ready": feature name, feature page, cards, menus and docs, with what the board does for AI assistants.

### Fixed
- License & Refund Policy: licenses renew automatically, and paid features switch off when one expires, as set in Freemius.

## [0.9.0-beta.174] - 2026-12-22

### Fixed
- Docs topic cards: "Open topic" is as wide as its words and arrow, with the hover line on the words only. The arrow shared `::after` with the plugin's hover line, which turned it into a full-width line with the arrow below it. The arrow is now the site's own icon.
- Text links: the hover line grows from the left everywhere. The theme's `a` transition covered only the colour, so lines drawn as a background appeared at once.
- One hover line per link: the topic pill on articles has none (it changes colour), and "All features" and links in the contact form no longer get two.
- Header menu: the hover line runs under the words only, not the icons or the Features arrow.

## [0.9.0-beta.173] - 2026-12-22

### Added
- Tutorial video, "Install the plugin and see your job board" (70 seconds, narrated, captions in the picture), in the installation article and on the Get Started page. Its recording scripts are in the plugin repository, `bin/tutorial-video`.

## [0.9.0-beta.172] - 2026-12-22

### Fixed
- The home page, Get Started page, download email and docs no longer tell people to create the board's pages: activating the plugin creates them.

## [0.9.0-beta.171] - 2026-12-22

### Added
- Get Started page (`/get-started/`, block `mjb/get-started-form`): an email sign-up that sends a signed 7-day download link for the free plugin. The zip is made from the plugin installed on the site, once per version. Sign-ups are listed under Plugin sign-ups, with a CSV of the people who asked for product updates.
- Home page hero: a 21-second film of the real product (search, shortlisting, interview invitation, owner's dashboard) with a pause button. It plays while on screen, and waits for a click when the visitor prefers less motion or saves data.
- Contact form: `?about=<topic>` chooses the topic.

### Changed
- "Get Started Free" goes to the Get Started page. Enquire on Complete Site goes to the Contact page with its topic chosen.
- Product tour: new screenshots of the current version.
- Privacy Policy and the installation article cover the emailed plugin.

## [0.9.0-beta.170] - 2026-12-22

### Fixed
- Home page: the 0.9.0-beta.169 step saved the page twice, and the second save removed the inline SVG icons. `mjb_theme_site_home_v2_icons` puts them back from the revision, and the step now saves once.
- "Get Started Free" in the synced call-to-action pattern on feature pages goes to the installation article too.

## [0.9.0-beta.169] - 2026-12-22

### Added
- Home page: a product tour (Job Seekers, Recruiters, Board Owners) with the dashboard's spinner between tabs, a three-step "How it works" section and a closing call to action. One-time step `mjb_theme_site_home_v2`; the page before it stays in the page's revisions.
- Open Graph and Twitter card tags on pages and posts (skipped when an SEO plugin is active), with a share image, and a search description for the home page.
- Job Buddy: on the marketing pages it greets people choosing a plugin, and it knows the plugin's features, plans and prices.
- Footer: Pay Transparency and Hiring Pipeline in the Features column.

### Changed
- Home page: the hero shows the real jobs page instead of a drawn card, and the badge no longer shows the beta version; new stats; six features first with "Show All 18 Features"; Pricing comes before Developers; a shorter Developers section with a corrected JSON sample; clearer wording in the comparison and plans.
- "Get Started Free" goes to the installation article (`mjb_theme_get_started_url()`) instead of the pricing section, in the header, menus and pages.
- Phones: Job Buddy's message no longer opens over the marketing pages.

## [0.9.0-beta.168] - 2026-12-22

### Fixed
- Docs: hovering an article card (docs home, topic pages) drew a dark line under it. It was the plugin's text-link line (Modern Job Board's mjb-shared.css reaches any link inside an "mjb-" class), now off for these whole-card links. Hover is now a light teal wash and a teal border with no shadow, on the article cards, the topic article lists and the topic cards.

## [0.9.0-beta.167] - 2026-12-21

### Changed
- Docs (Screening questions) and the Employer & candidate accounts feature page: follow-up questions and the 20-question limit (Modern Job Board 0.9.0-beta.287). One-time step `mjb_theme_site_screening_followups` updates the existing pages.

## [0.9.0-beta.166] - 2026-12-21

### Changed
- Feature filter (home page and Features page): choosing a category shows the dashboard's spinner briefly, then the cards, as a dashboard tab does.

## [0.9.0-beta.165] - 2026-12-21

### Changed
- Plan band: Compare Plans is the site's white button (`.btn-white`) with orange text, and uses its standard hover (a darker orange border and text). The lift, glow and light sweep are gone.

## [0.9.0-beta.164] - 2026-12-20

### Changed
- Plan band: a light teal and a light orange now lead into the orange on the right (on phones lower down, so the text stays on teal); the dot pattern is gone; and the faint border and 1px edge shadow are removed, which showed as a thin dark rim against the orange.

## [0.9.0-beta.163] - 2026-12-20

### Changed
- Plan band: the background turns orange over the right quarter (through a lighter orange, so the blend stays clean), and on phones over the bottom, where the button sits. Compare Plans is now white with orange text and an orange light sweep, so it stands out against the orange.

## [0.9.0-beta.162] - 2026-12-20

### Changed
- **Plan band under the home page features** stands out: a deep teal gradient with drifting orange and teal light and a fine dot grid, an orange trophy tile that floats with a pulsing ring, the words Pro and Business shown as the card badges, and an orange Compare Plans button with a light sweep and a lift on hover. Motion stops for visitors who prefer reduced motion.

## [0.9.0-beta.161] - 2026-12-20

### Changed
- Pro feature cards (the orange icons) hover in orange: the top border, the pointer spotlight, the edge and the shadow, on the home page, the Features page and the "More features" rows. Other cards keep their teal hover.

## [0.9.0-beta.160] - 2026-12-19

### Fixed
- With the full-height page layout (beta.159), a content block centred with `margin: 0 auto` could shrink to its content on a short page. The page's content blocks (main, sections, containers) keep their full width, up to their own maximum, with zero specificity so any width set elsewhere still wins.

## [0.9.0-beta.159] - 2026-12-19

### Fixed
- **Short pages: no gap under the footer.** The page is now at least the window's height and the footer grows into any space the content leaves, so its gradient reaches the bottom of the window (`css/site.css`). The footer itself is unchanged: no extra block. wp-admin and the block editor, which also load this file, are left out, and signed-in pages allow for the admin bar.

## [0.9.0-beta.158] - 2026-12-19

### Changed
- The loading bar at the top of the page is solid orange (the accent colour) with an orange glow, instead of a teal-to-orange gradient, so it stands out more.

## [0.9.0-beta.157] - 2026-12-19

### Fixed
- The Private CVs card kept its old description: its heading holds the `[mjb_doc plural]` label, which the card step did not match. The step now matches the label and runs once more (`mjb_theme_card_points_v2`); its copy uses the label, so it says CVs or Resumes as the board does.

## [0.9.0-beta.156] - 2026-12-19

### Changed
- **Feature cards: a summary and three points.** Each home page card's description is now one short sentence and three ticked points (`mjb_theme_card_points_v1`, copy in `mjb_theme_site_card_copy()`), saved without HTML filtering. The ticks take the plan's colour and pop on hover. The Features page and "More features" tiles show the same points (`points` in the recorded cards), and the Features menu keeps using the summary.

## [0.9.0-beta.155] - 2026-12-19

### Changed
- **Feature cards redesigned** on the home page, the Features page and the "More features" rows of every feature page (`inc/feature-pages.php`, `css/styles.css`, `css/home.css`):
  - a category filter above the full grid: All Features, Job Seekers, Employers & Recruiters, Monetization & AI, Developers & Admin, each with its count (`js/feature-filter.js`, arrow keys move between them);
  - a badge on every card: the plan for Pro and Business features (orange and deep teal), otherwise a short tag such as Search, Privacy or API, and a New badge on Hiring Pipeline and Pay Transparency (filter `mjb_theme_new_features`);
  - soft icon tiles in the plan's colour that turn solid on hover, and a teal edge and wash on new features;
  - on the home page, a band under the grid: every feature is in the free plugin unless it says Pro or Business, with Compare Plans.
  All of it is added when the page is shown; the page content is unchanged.

## [0.9.0-beta.154] - 2026-12-19

### Fixed
- **Home page icons.** The one-time steps in beta.152 and beta.153 saved the home page on a visitor's request with WordPress HTML filtering on, which removed its inline SVG icons (the hero and every feature card), and beta.153 put the two new cards after the features grid instead of in it. `mjb_theme_home_restore_v1` takes the newest revision that still has the icons, adds the beta.152 wording, puts Pay Transparency after Predictive Search and Hiring Pipeline after Employer & Candidate Accounts in the grid, and saves the page as built. Nothing changes if no such revision exists.
- Set-up steps now save content without HTML filtering (`mjb_theme_site_save_content()`), as the page set-up already did. The docs and feature pages they changed hold no markup the filter removes.

## [0.9.0-beta.153] - 2026-12-19

### Added
- **Hiring Pipeline feature page** (`hiring-pipeline` in `inc/feature-content.json`, hero copy in `inc/blocks.php`): stages, star ratings, the screening filter, private notes, interview invitations with a booking link, Application Progress for candidates, the hiring funnel and time in stage, @mentions for recruiter teams, the plan and common questions.
- **Pay Transparency feature page** (`pay-transparency`): pay on every job, the Any Pay filter (salaries compared with salaries, rates with rates), pretty pay URLs and alerts, candidates' availability, work types and expected pay (private unless shared), the plan and common questions.
- **Two animated illustrations** (`inc/feature-art.php`): `pipeline` (funnel bars, an interview calendar, a note with an @mention and an email) and `pay` (an Any Pay search, suggestions with job counts, a job card with a pay pill and falling coins).
- Their cards are added to the home page features grid once (`mjb_theme_new_feature_pages_v1`), after Employer & Candidate Accounts and Predictive Search, and the pages are made from the copy as for any new card. The Features page plan table names the new features.

## [0.9.0-beta.152] - 2026-12-19

### Changed
- Home page: the hero, the feature cards (Frontend Job Submission, Predictive Search, Employer & Candidate Accounts, Job Buddy) and the plan lists mention this month's features: the pay filter, duplicate a job and expiry reminders, availability and expected pay, Application Progress, private notes, interview invitations with a booking link, the hiring funnel, the Job Buddy greeting and @mentions for recruiter teams. Applied live once (`mjb_theme_home_new_features_v1`); only adds words.

## [0.9.0-beta.151] - 2026-12-18

### Changed
- Docs and the Employer & Candidate Accounts feature page cover @mentions in private notes (Modern Job Board 0.9.0-beta.281, Pro 0.1.0-alpha.52): the stages and notes article, recruiter teams, and the Mentioned in a note email. Applied live once (`mjb_theme_note_mentions_v1`).

## [0.9.0-beta.150] - 2026-12-18

### Changed
- The Predictive Search feature page says pay searches match salaries with salaries and rates with rates (Modern Job Board 0.9.0-beta.280). Applied live once (`mjb_theme_pay_kinds_v1`).

## [0.9.0-beta.149] - 2026-12-18

### Changed
- Docs and the Employer & Candidate Accounts feature page cover candidate availability, work types, relocation and expected pay (Modern Job Board 0.9.0-beta.279): the candidate accounts article, the dashboard table and an Availability and pay card. Applied live once (`mjb_theme_candidate_details_v1`).

## [0.9.0-beta.148] - 2026-12-18

### Changed
- Docs and the Employer & Candidate Accounts feature page mention the hiring funnel and time in stage on the recruiter Overview (Modern Job Board 0.9.0-beta.278). Applied live once (`mjb_theme_hiring_report_v1`).

## [0.9.0-beta.147] - 2026-12-18

### Changed
- Docs and the Employer & Candidate Accounts feature page cover Invite to Interview with a booking link (Modern Job Board 0.9.0-beta.277): the recruiter accounts article, the {booking_url} and {booking_button} tags and when the Interview Invitation is sent, a step line and an Interview invitations card. Applied live once (`mjb_theme_interview_invites_v1`).

## [0.9.0-beta.146] - 2026-12-17

### Added
- **Pay on the demo jobs.** One-time set-up step `mjb_theme_demo_pay_v1` gives every demo job that shows no pay a realistic range, so the jobs page's pay filter (Modern Job Board 0.9.0-beta.274) and Google for Jobs have pay to work with. It comes from the role in the title and its seniority, in the currency of the job's country (US dollars for remote jobs, ZAR per month for South Africa): yearly for full-time, hourly for part-time, a day rate for contracts. The same job always gets the same pay, and jobs that already show pay are left alone.

## [0.9.0-beta.145] - 2026-12-17

### Changed
- **Predictive search feature page: the pay filter** (Modern Job Board 0.9.0-beta.274): the fields that suggest, the address for pay, and the FAQ on which fields candidates search by. One-time set-up step `mjb_theme_pay_filter_v1` updates the live page.

## [0.9.0-beta.144] - 2026-12-17

### Changed
- **Docs and the accounts feature page: the screening filter** (Modern Job Board 0.9.0-beta.273). Screening questions explains the toolbar filter; the feature page no longer says screened applications can't be filtered. One-time set-up step `mjb_theme_kb_screening_filter_v1` updates the live pages.

## [0.9.0-beta.143] - 2026-12-17

### Changed
- **Docs and the job submission feature page: duplicating a job and the expiry reminder** (Modern Job Board 0.9.0-beta.272). Settings reference has the Expiry Reminder setting, Email notifications the Job About to Expire email, Posting and managing jobs the Duplicate action and the reminder, and the feature page a Duplicate a job card. One-time set-up step `mjb_theme_duplicate_reminder_v1` updates the live pages.

## [0.9.0-beta.142] - 2026-12-17

### Changed
- **Docs and the accounts feature page: private notes on applications** (Modern Job Board 0.9.0-beta.271, Pro 0.1.0-alpha.51). Application stages and ratings has a Private notes section, the recruiter AI assistant's tool list says its notes are the dashboard's, and the feature page mentions notes. One-time set-up step `mjb_theme_application_notes_v1` updates the live pages.

## [0.9.0-beta.141] - 2026-12-17

### Changed
- **Docs and the accounts feature page: Application Progress** (Modern Job Board 0.9.0-beta.270). Candidate accounts explains the window with each step and its date; Application stages notes that internal stages stay out of it; the feature page's dashboard table mentions the steps. One-time set-up step `mjb_theme_application_progress_v1` updates the live pages.

## [0.9.0-beta.140] - 2026-12-17

### Changed
- **Docs, PHP hooks:** the admin console's hooks for an add-on's own tab (`mjb_admin_tabs`, `mjb_admin_tab_{tab}`, `mjb_admin_tab_counts`, `mjb_admin_list_tabs` with `window.mjbAdminTabs.reloadList()`, and `mjb_admin_range_tabs`), Job Buddy's `mjb_job_buddy_greeting` and `mjb_job_buddy_tooltip`, and an example that adds a tab. One-time set-up step `mjb_theme_kb_php_hooks_v1` updates the live article.

## [0.9.0-beta.139] - 2026-12-17

### Changed
- **Job Buddy feature page** brought up to Modern Job Board Pro 0.1.0-alpha.49: the smiling orange button that grins every 10 seconds, with its greeting, instead of the "sparkles" and "pulsing" button; the Questions tab's 7, 30 and 90 days or all time, search, sorting and copy button; recruiters seeing the words most asked for; and the greeting and welcome message with the visitor's first name. Both screenshots show the smiley in the chat header, and the phone one the new welcome, "Hi there! …". The Job Buddy illustration has the orange smiley as the assistant and the button.
- **Docs:** the Settings reference names the pop-up message and candidate demand, and the Admin console lists the Job Buddy Questions tab (Business).
- One-time set-up step `mjb_theme_job_buddy_pages_v1` updates the live feature page and both docs articles, through the new `mjb_theme_site_replace_in()`; `inc/feature-content.json` has the same copy for new sites.

## [0.9.0-beta.138] - 2026-12-17

### Changed
- **Docs, Job Buddy:** tags in the pop-up and welcome messages, and the default pop-up's "Hi there!" or "Hi Thandi!" (Modern Job Board Pro 0.1.0-alpha.47). One-time set-up step `mjb_theme_kb_bubble_tags_v1` updates the live article.

## [0.9.0-beta.137] - 2026-12-17

### Changed
- **Docs, Job Buddy:** the Pop-up message setting, and the smiling button whose ring pulses as it grins (Modern Job Board Pro 0.1.0-alpha.46). One-time set-up step `mjb_theme_kb_bubble_v1` updates the live article.

## [0.9.0-beta.136] - 2026-12-16

### Changed
- **Docs, Job Buddy:** the Questions tab's date range (shared with the Dashboard), the change figures and View links on the cards, sorting by any column, and the copy button (Modern Job Board Pro 0.1.0-alpha.44). One-time set-up step `mjb_theme_kb_questions_range_v1` updates the live article.

## [0.9.0-beta.135] - 2026-12-16

### Changed
- **Docs, Job Buddy:** the Job Buddy Questions tab as it now is (Modern Job Board Pro 0.1.0-alpha.42): the cards for every result, which add up to the total; "Answered with jobs" instead of "Showed jobs", with how many jobs each answer showed; search, page size and a CSV of what is shown. One-time set-up step `mjb_theme_kb_questions_cards_v1` updates the live article.

## [0.9.0-beta.134] - 2026-12-15

### Fixed
- **Space between icon and label in the Candidate and Recruiter menus on store pages.** The spacing came only from the plugin's stylesheet, which cart and checkout don't load, so the icons touched the labels there. The theme's `css/styles.css` now has the same rule.

## [0.9.0-beta.133] - 2026-12-15

### Changed
- **Docs, Job Buddy:** new section "Show recruiters what candidates are looking for" (Modern Job Board Pro 0.1.0-alpha.31): what recruiters see on their Overview, what they never see, and how to turn it off. One-time set-up step `mjb_theme_kb_candidate_demand_v1` adds it to the live article before Troubleshooting, unless it's already there.

## [0.9.0-beta.132] - 2026-12-15

### Changed
- **Store pages use the demo header and footer.** Cart, checkout (including order received), account, shop and product pages now count as demo pages (`mjb_theme_is_store_page()`), so a recruiter who clicks Buy in the demo dashboard stays in the demo board's navigation and Live Demo footer instead of switching to the marketing site's.

## [0.9.0-beta.131] - 2026-12-15

### Changed
- **The live "Selling with WooCommerce" article gets the Packages-tab text.** One-time set-up step `mjb_theme_kb_packages_tab_v1` replaces the two old sentences, if the article still has them, with the text of `inc/kb/woocommerce-monetization.html`: recruiters buy from the Packages tab, which lists the packages with a Buy button each, and `[mjb_packages]` is optional. It runs on the first page load, on staging and local alike.

## [0.9.0-beta.130] - 2026-12-15

### Added
- **The demo board has its own footer links.** New menu location **Live Demo Footer Menu** (Appearance → Menus). On the demo board's pages (jobs, companies, blog, sign-in, registration and dashboards: the same pages that get the Live Demo navbar), the footer shows that menu instead of the product's Footer Menu, so the links are about the board rather than the product's features and pricing. Without a menu assigned to it, those pages keep the Footer Menu.
- **One-time set-up builds the menu** (option `mjb_theme_demo_footer_menu_v1`), in four columns:
  - **Job seekers:** Search for jobs, Companies, Create a free account, Sign in, Your dashboard.
  - **Recruiters:** Post a job, Create a recruiter account, Sign in, Recruiter dashboard.
  - **This demo:** Blog, About Modern Job Board, Get Modern Job Board.
  - **Legal:** Privacy Policy, Terms of Use, Cookie Policy.
  Board pages are linked as pages, so the links follow their slugs. The step is skipped if the location already has a menu; after that, the menu is edited in Appearance → Menus.
- `mjb_theme_footer_location()`; `mjb_theme_footer_menu_tree()` takes an optional location.
- **Docs, Selling with WooCommerce** (`inc/kb/woocommerce-monetization.html`), for Modern Job Board 0.9.0-beta.264 and Pro 0.1.0-alpha.30: recruiters buy from the Packages tab, which lists the packages with a Buy button each; `[mjb_packages]` is optional. The live article on staging and local needs the same edit.

## [0.9.0-beta.129] - 2026-12-13

### Added
- **Screenshots on the four feature pages that had none,** on a desktop and a phone like the other twelve (`images/features/desktop/` and `mobile/`, 1920 × 1200 and 780 × 1526 WebP). Each comes after the page's opening answer, with a caption and alt text for both images:
  - **Job Buddy:** the chat on the jobs page, asked "Are there any jobs in Cape Town?", answering with three job cards and a Search all jobs button (`job-buddy.webp`);
  - **AI Tools:** a Data Analyst job's applications sorted by best match, with the top applicant's AI review open (`ai-tools.webp`);
  - **Recruiter MCP:** the recruiter dashboard's AI assistant tab, with the server address and Claude and ChatGPT connected (`recruiter-mcp.webp`);
  - **REST API, Feeds & Webhooks:** Settings › API Keys with two keys (`api-keys.webp`).
- They were taken from the local test board with Modern Job Board 0.9.0-beta.255 and Pro 0.1.0-alpha.25. The board's address is shown as jobs.example.com. Job Buddy's answer is a fixed test reply, because the test board has no AI account; the job cards, button and chat window are the plugin's own.
- On staging, the four live pages were given the same blocks directly.

### Changed
- **Docs, Job Buddy** (`inc/kb/job-buddy.html`), for Modern Job Board Pro 0.1.0-alpha.26: Job Buddy also knows how applying and reviewing work (what applying needs, screening questions, emails, the board's stages and which notify the candidate, AI review), so it can answer "How are applications reviewed?". On staging and local, the live article was updated directly.
- **Docs, Job Buddy** (`inc/kb/job-buddy.html`), for Modern Job Board Pro 0.1.0-alpha.27: Job Buddy's board facts are grouped by topic, and each question gets the topics it is about. On staging and local, the live article was updated directly.
- **Docs, Job Buddy** (`inc/kb/job-buddy.html`), for Modern Job Board Pro 0.1.0-alpha.28: the questions report is the **Job Buddy Questions** tab in the admin's top row, with a 30-day count; the troubleshooting row gives the full settings path. On staging and local, the live article was updated directly.
- **Docs, Selling with WooCommerce** (`inc/kb/woocommerce-monetization.html`), for Modern Job Board Pro 0.1.0-alpha.29: products are chosen by name in **Pay-per-post product** and **Application unlock product**, and purchases take effect when the gateway confirms payment (or when a bank-transfer or cash order is marked Completed). On staging and local, the live article needs the same update.

## [0.9.0-beta.128] - 2026-12-11

### Changed
- **Docs, AI tools** (`inc/kb/ai-tools.html`), for Modern Job Board Pro 0.1.0-alpha.24: a key saved in the settings now takes priority over the server's `OPENROUTER_API_KEY`, and the saved key can be removed to go back to the server key. On staging, the live article was updated directly.
- **Docs, Job Buddy and AI tools** (`inc/kb/job-buddy.html`, `inc/kb/ai-tools.html`), for Modern Job Board Pro 0.1.0-alpha.20: the settings paths are now Settings → Integrations → AI Tools → AI Settings, and → Job Buddy. On staging, the live articles were updated directly.
- **Docs, Job Buddy** (`inc/kb/job-buddy.html`), for Modern Job Board Pro 0.1.0-alpha.19:
  - Job Buddy knows how the board works from its settings: what accounts give, who can post, whether posting is free or paid, approval, and how long jobs stay up;
  - "About this board" is now for what it can't know (audience, prices, contact);
  - troubleshooting mentions the 20-second wait, the second try on free models, and the last-failure notice.
  - the Button setting: "Bottom-right corner" now sits where a scroll-to-top button is and moves up above it; the button is orange and pulses.
  This is a starter file; on staging the live article was updated directly.
- **Job Buddy feature page copy** (`inc/feature-content.json`): the "Made for phones" card and the "Where does the button go?" answer describe the new button behaviour. On staging, the live page was updated directly.

### Fixed (Freemius portal)
- **No sideways scrolling in the account page.** Freemius gives each portal table a fixed width (Websites 1650px, Downloads 1600px, Licenses 1500px, Subscriptions and Invoices 1300px) with columns that never shrink. In the account page's iframe the table area is about 900px, so the tables scrolled sideways.
  - Now, whenever a table's card is narrower than 1650px (a container query on the card), each row becomes an MJB card: the logo, product and details arrow on a title line, and every other value below as a field with its column name as a small muted label.
  - Nothing is hidden. The licence key keeps its show and copy buttons and is shortened with "…" if space runs out.
  - The filter bar and the Add Website row lose their fixed widths.
  - The first card sits 1rem below the top of its box (or below the filter bar), the same as the 1rem at the sides.
  - Checked on every portal page at the iframe's desktop width (901px) and at 390px: nothing is wider than its container.
- **Section headings have rounded corners.** The tinted heading bars in the FAQ (Installation, Billing & payments, Invoices, Downloads) and in My Profile (Billing, ID & Keys, Close your account) had square corners. They now have MJB's 8px inner radius.
- **Product logos aren't cropped.** Freemius rounds the table icons into circles (50%) and the sidebar logo too (20px), which cut off the edges of the MJB logo's figure and briefcase. The logo file has its own rounded corners, so it is now shown whole.

### Changed (wording)
- **Job Buddy is an "AI assistant"**, not an "AI helper", everywhere it appears:
  - the feature page copy and hero ("An AI assistant that knows your jobs");
  - the AI Tools page question;
  - the Features overview plan table;
  - the Job Buddy docs article and its excerpt;
  - the Introduction, Plans and license keys, Settings reference, and Shortcodes and blocks docs.

  On staging, the live pages were updated directly.

### Changed (Freemius)
- **Freemius dropdowns look like MJB menus** (`css/freemius-checkout.css`, `css/freemius-portal.css`). They now match the plugin's `.mjb-jobs-menu`:
  - a 12px panel with a #E2E7E7 hairline and MJB's pop shadow, with a 0.35rem inset;
  - items 0.15rem apart, with 8px corners and 0.55rem × 0.7rem padding, in 14px medium #3D4F58 text;
  - hover, keyboard focus and the chosen item in #ECF4F3 with teal text (Freemius showed a solid teal bar and a grey hover);
  - the search box has 8px corners.

  The rules cover Freemius's `fs-select` (checkout Country and language pickers, and any in the portal). The portal also gets matching rules for its Material select, autocomplete and menu panels:
  - Freemius adds its own Material rules at runtime, after this file and scoped to its components, so the portal rules use `!important`.
  - Material scrolls a select or autocomplete to the chosen item by counting 48px per row. Those rows therefore stay 48px tall, and the MJB item (8px corners, 2.4px apart, tint and teal text) is drawn inside the row with `::before`. Without this, the Country list opened at Åland Islands instead of the saved country.
  - Menus take the exact MJB size.

## [0.9.0-beta.127] - 2026-12-11

### Added
- **Job Buddy (Pro) feature page copy** (`job-buddy-pro` in `inc/feature-content.json`, hero copy in `inc/blocks.php`). It covers:
  - what Job Buddy is and how it answers (the board finds the jobs, the AI only writes the reply);
  - what visitors get, and why it is safe on a public site;
  - Job Buddy Advanced on Business;
  - the AI services, the plan, and common questions.
  The page is created from this copy when a "Job Buddy (Pro)" card is added to the home page features grid.
- **Job Buddy illustration** (`job-buddy` in `inc/feature-art.php`): a chat with a question, an answer with a sparkles avatar, two job cards and the floating button.
- **Docs: Job Buddy** (`inc/kb/job-buddy.html`), in Candidates and recruiters, after AI tools. It covers:
  - what Job Buddy can see, and how to turn it on;
  - its settings, and adding it to a menu or page;
  - how answers are checked, and privacy;
  - Job Buddy Advanced, and troubleshooting.
  Existing sites get it once through `mjb_theme_kb_v5`.

### Changed
- **AI Tools page copy**: a question pointing to Job Buddy.
- **Features overview plan table**: Pro lists Job Buddy; Business lists Job Buddy Advanced.
- **Docs starter content**: these files now mention Job Buddy. Live pages are not overwritten.
  - Introduction, and Plans and license keys (Job Buddy on Pro, Job Buddy Advanced on Business);
  - Settings reference (Integrations → Job Buddy);
  - AI tools (a link to Job Buddy);
  - Shortcodes and blocks (the Job Buddy button block and `[mjb_job_buddy]`);
  - the Candidates and recruiters topic description.

## [0.9.0-beta.126] - 2026-12-10

### Fixed
- Documentation search: the topic cards' icons showed through the suggestions list. The content hero is its own stacking layer (`isolation: isolate`), so the list (z-index 30) could not rise above the positioned icons that come after the hero. A hero that holds the search is now lifted (`z-index: 2`), and the search box itself sits on `z-index: 5` for when it is placed outside a hero.
- Documentation search: the clear (×) button was the browser's blue one; it is now a Lucide x in the muted ink, darker on hover.

## [0.9.0-beta.125] - 2026-12-10

### Changed
- License & Refund Policy starter content (`inc/pages/license-refund-policy.html`): the refund window for Pro and Business is 30 days instead of 14, matching the Freemius refund setting, and development time already used on Business is not refunded. The live page on staging was updated the same way.

## [0.9.0-beta.124] - 2026-12-10

### Added
- `css/freemius-checkout.css`: Freemius Checkout in the MJB look. It overrides only the checkout's CSS variables: DM Sans (from this theme's fonts), MJB teal for buttons, links and focused fields, MJB greys for text, borders and backgrounds, MJB status-box colours, 8px fields and 12px panels, a dark ink footer. The chosen payment method (Card or PayPal) is a teal selected tile. Freemius loads it from Plans › Customization › Custom Checkout CSS file.

## [0.9.0-beta.123] - 2026-12-09

### Fixed
- Customer Portal sign-in screen on phones: it scrolled sideways. Freemius fixes the sign-in form at 320px or wider inside a padded box, which needs 400px or more. The form now shrinks to fit (`css/freemius-portal.css`).
- Account page on phones: the portal runs edge to edge, so it gets the screen's full width.

## [0.9.0-beta.122] - 2026-12-09

### Fixed
- Customer Portal sign-in screen: the Stay logged in checkbox was a circle in Freemius's colour. Portal checkboxes now use MJB's choice box: a rounded square with a grey border, teal with a white tick when checked.

## [0.9.0-beta.121] - 2026-12-09

### Added
- Customer Portal block (`mjb/customer-portal`, `inc/portal.php`): Freemius's Customer Portal, where buyers manage their licences, subscriptions, invoices and downloads, embedded in a page on this site. It works like Freemius's own embed plugin (their script puts the portal in an iframe) without needing that plugin. Embedded, the portal always opens with the store's public key, so it always has the MJB look; opened directly on customers.freemius.com, it only did when the link included the key. It fills the window below the navbar and scrolls inside. In the editor it shows a placeholder, because the portal won't load inside the editor's iframe.
- Account page (`/account/`, from `inc/pages/account.html`), created once by the site set-up with the Customer Portal block. It is kept out of search results (`noindex`). In Freemius, Store › Settings › Customer Portal › Customer Portal URL points to it, so Freemius's emails send buyers here.

## [0.9.0-beta.120] - 2026-12-09

### Fixed
- Customer Portal, My Profile: Change Email and Change Password showed as pink danger buttons (Freemius marks them "warn"). They, and the Copy and Show buttons beside the keys, are now MJB outline buttons.
- Customer Portal: Freemius's magenta, which it hard-codes for warn states (invalid-field underlines and labels, warn icons, checkboxes, progress bars, warn buttons), is now MJB's danger red.

## [0.9.0-beta.119] - 2026-12-09

### Added
- `css/freemius-portal.css`: the Freemius Customer Portal (where buyers manage their licence, subscription, invoices and downloads) in the MJB look. Freemius loads it from Store › Settings › Customer Portal › Customer Portal CSS Stylesheet. It sets the portal's `--fs-ds-theme-*`, `--fs-ds-typography-*` and `--fs-ds-appearance-*` variables to MJB's colours, DM Sans, 12px corners and 40px buttons.
- `fonts/.htaccess`: lets other sites load the DM Sans files (an `Access-Control-Allow-Origin` header on `.woff2`), which the portal on customers.freemius.com needs.

## [0.9.0-beta.118] - 2026-12-09

### Changed
- Get Pro and Get Business open Freemius's checkout for the Modern Job Board Pro add-on (product 47775, plans 84172 and 84173), billed yearly for one site. Freemius takes the payment and emails the licence key and download link. The pricing cards' `/checkout/?plan=pro` and `?plan=business` links are unchanged: `inc/buy.php` now redirects them to Freemius instead of putting the plan's WooCommerce product in the cart, so no page content needed editing. An unknown plan still goes to the pricing section; Complete Site stays on the contact form.
- `mjb_theme_plans()` maps plans to Freemius plan IDs (filter `mjb_theme_plans`); new `mjb_theme_freemius_checkout_url()`. `checkout.freemius.com` is added to the allowed redirect hosts.

### Removed
- Selling licences through WooCommerce on this site (the `mjb-pro` and `mjb-business` products are no longer used). WooCommerce itself stays installed.

## [0.9.0-beta.117] - 2026-12-07

### Changed
- **Copy for the free plugin plus Pro add-on** (plugin 0.9.0-beta.251, Modern Job Board Pro 0.1.0-alpha.9): the free plugin has no job limit, and Pro and Business are plans for the separate Modern Job Board Pro add-on. Starter content updated to match: Features overview plan table and FAQ, Frontend Job Submission, WooCommerce Monetization and Admin Dashboard page answers (`inc/feature-content.json`); About Us and the License & Refund Policy plan table (`inc/pages/`); and the docs Introduction, Installation, Admin console, Settings reference, Posting and managing jobs (the job-limit note is gone), Email notifications ("Powered by" is off until switched on), Going live, PHP hooks (`mjb_free_active_job_limit` removed; the plan hooks belong to the add-on) and Development and testing.
- **Docs: Plans and license keys** describes installing Modern Job Board Pro and activating the license under Modern Job Board → Licence, what happens when a license expires or the add-on is switched off, and that no plan limits jobs (new `#no-job-limit` section; the "Free plan limits" section is gone).
- These are starter files; on staging the same changes were made to the live pages and articles, and to the home page pricing and FAQ, which only exist in the database.

## [0.9.0-beta.116] - 2026-12-04

### Added
- **Docs: Recruiter teams** (`inc/kb/recruiter-teams.html`), in Candidates and recruiters: turning teams on and the team size, inviting a teammate and what happens when they open the link, what teammates and owners can each do, removing and leaving, who can join, and the meta, actions and email placeholders for developers. Existing sites get it once through `mjb_theme_kb_v4` (adds missing articles only).

### Changed
- **Employer & Candidate Accounts page copy**: a section on several recruiters sharing one company account, the plan answer and a new FAQ.
- **Features overview plan table** and the **License & Refund Policy** starter page: Business lists recruiter teams.
- **Docs starter content**: Screening questions and Email notifications cover screening answers in the New Application email and `{screening_answers}` (plugin 0.9.0-beta.239); Candidate accounts mentions an admin can add a CV from the candidate's page (plugin 0.9.0-beta.238); CV privacy says a candidate deleting their own account anonymises their applications (plugin 0.9.0-beta.237); Recruiter accounts has the Team tab and links to Recruiter teams; Settings reference has Recruiter teams; Plans and license keys and the introduction list recruiter teams under Business; Email notifications has the Recruiter team invitation email, its placeholders, and says New Application goes to the recruiter who posted the job.

## [0.9.0-beta.115] - 2026-12-04

### Added
- **Docs: Application stages and ratings** (`inc/kb/application-stages-and-ratings.html`), in Candidates and recruiters: the starting stages, renaming, adding and reordering, Notify candidate, removing a stage, star ratings, and the codes, filter and action for developers. Existing sites get it once through `mjb_theme_kb_v3` (adds missing articles only).

### Changed
- **Employer & Candidate Accounts page copy**: a section on changing stages and rating applications, the "sorts it" step, the plan answer and a new FAQ.
- **Features overview plan table**: Free lists custom application stages and star ratings.
- **Docs starter content**: Recruiter accounts and Candidate accounts describe editable stages, Notify candidate and ratings; Applications API shows `rating` and explains custom stage codes; AI assistant for recruiters says the status filter follows the board's stages; Settings reference has Application stages.

## [0.9.0-beta.114] - 2026-12-04

### Fixed
- **The features grid and the Features menu link to the page each card links to.** They used the card title's slug, so a card renamed after its page was made (for example "AI Assistant for Recruiters (Business)", whose page is `/features/recruiter-mcp-business/`) sent visitors to a second, auto-created page instead. A card's own Learn More link to `/features/{slug}/` on this site now decides its slug; cards without one still use the title. No pages are deleted: the two pages created this way stay as they are.

## [0.9.0-beta.113] - 2026-12-03

### Added
- **AI Tools (Pro) feature page copy** (`inc/feature-content.json`, hero copy in `inc/blocks.php`): what the AI review and Write with AI do, how a review works, the services you can use (Anthropic, OpenAI, OpenRouter, any OpenAI-compatible service), how candidates and costs are protected, the plan, and questions. The page is created from this copy when an "AI Tools (Pro)" card is added to the home page features grid.
- **AI review illustration** (`ai-review` in `inc/feature-art.php`): a [mjb_doc lower] with skill chips beside a match score card.
- **Docs: AI tools and Screening questions** (`inc/kb/ai-tools.html`, `inc/kb/screening-questions.html`), in Candidates and recruiters. Existing sites get them once through `mjb_theme_kb_v2`, which only adds articles that are missing and never changes existing ones.

### Fixed
- **Section anchors on feature pages no longer contain the shortcode.** A question heading with `[mjb_doc]` gets an anchor such as `#can-recruiters-search-inside-cvs`, as the existing pages have, instead of `#…-mjb_doc-plural-lower`.

### Changed
- **Private CVs page copy**: searching inside [mjb_doc plural lower], and answering export and erase requests through the WordPress privacy tools; the plan and GDPR/POPIA answers mention both.
- **Employer & Candidate Accounts page copy**: screening questions (answer types, must-have answers, Meets all / N missed).
- **Features overview plan table**: Free lists screening questions and search inside [mjb_doc plural lower]; Pro lists the AI tools.
- **Docs starter content**: [mjb_doc] privacy (search, export and erase), Settings reference (Integrations → AI Tools), Plans and license keys and Introduction (AI tools on Pro, screening and search on Free), Recruiter accounts (search, screening answers, AI match). These are starter files: live pages are not overwritten.

## [0.9.0-beta.112] - 2026-12-02

### Added
- **`images/mjb-logo-email-2x.png`**: the Modern Job Board logo at twice its email size (1184×192, from `MJB logo.svg`), for Emails › Design › Logo so the email header logo is sharp on phones and high-resolution screens.

## [0.9.0-beta.111] - 2026-12-01

### Added
- **`images/mjb-plan-icon.jpg`**: the MJB icon on a light square (600×600), used as the product image for the Pro and Business plans in WooCommerce.

## [0.9.0-beta.110] - 2026-12-01

### Changed
- **Get Pro and Get Business go straight to checkout.** `/checkout/?plan=pro` (or `business`) puts that plan in the cart (replacing any other plan) and opens WooCommerce checkout. The product is found by SKU (`mjb-pro`, `mjb-business`), so the links work on staging, production and local copies. Without WooCommerce or the product, the link falls back to the pricing section. The pricing buttons no longer open an email.

## [0.9.0-beta.109] - 2026-11-30

### Changed
- **Licence wording follows the plugin's move to GPLv2 or later.** License & Refund Policy, About Us and the docs index starter content no longer call the plugin proprietary. The policy now says a paid plan buys the key, updates and support; keys may not be shared; the name and logo stay ours. These are starter files: the live pages are not overwritten.

## [0.9.0-beta.108] - 2026-11-30

### Fixed
- **Docs pages have space at the bottom of the grey content area.** The same gap as at the top (2rem, 3rem on desktop), so the article, Previous/Next links and "Still need help?" no longer run into the site footer.

## [0.9.0-beta.107] - 2026-11-26

### Changed
- New Post a Job screenshots on the Frontend Job Submission page, showing the full description editor (plugin 0.9.0-beta.200).

### Fixed
- **The back-to-top button no longer covers the recruiter dashboard's save bar.** On the Company tab and Post a Job it now sits above the sticky bar, and higher on phones where the Post a Job bar wraps to two rows (it was covering the Next button).

## [0.9.0-beta.106] - 2026-11-26

### Changed
- **Frontend Job Submission page and docs match the new Post a Job form** (plugin 0.9.0-beta.199). The answer, the steps, the field table and the FAQ now describe the four-step form in the recruiter dashboard and its new fields (type, category, location, workplace, pay, WhatsApp, notify addresses, go-live date, Feature this listing, new-company logo, drafts). New desktop and phone screenshots of the form.
- KB **Posting and managing jobs**: the job form's four steps.

## [0.9.0-beta.105] - 2026-11-25

### Fixed
- **Feature page hero illustrations no longer cover the intro text.** The large pale circle behind each illustration reached above the illustration's frame and, on pages with a long intro, painted over its last line. Both background circles now sit inside the frame, and the intro text is layered above the illustration so nothing can cover it.

## [0.9.0-beta.104] - 2026-11-25

### Changed
- **The white answer boxes get the feature cards' hover effect.** On the feature pages, the Features page and About Us, hovering the answer box now shows the teal spotlight that follows the mouse, a teal border and a slight lift. The teal plan boxes are unchanged.

## [0.9.0-beta.103] - 2026-11-25

### Added
- **Animated illustrations in the question boxes.** The answer box at the top of each feature page, the Features page and About Us, and the "Is it free?" plan box on each feature page, now show a small layered illustration to the left of the text: a tinted back panel, a card drawn for the page's topic (the job form, search suggestions, a map with pins, a chat with the AI assistant and so on) and an icon chip. The panel and chip float slowly on their own timings, like the chart chip in the home hero, with one small touch per card such as a blinking caret or a bobbing pin. Plan boxes show a mini pricing card in the plan's colours: teal for Free, orange for Pro, deep teal for Business.
- The illustrations are added when the page is shown, so page content in the editor is unchanged. They fade in as they scroll into view, stack above the text on phones, and stay still for visitors who prefer reduced motion. Screen readers skip them.

## [0.9.0-beta.102] - 2026-11-25

### Changed
- **Feature cards on every page get the home page's teal hover glow.** The feature tiles (Features page and "More features" on each feature page) and the icon cards on feature pages and About Us now show the soft teal spotlight that follows the mouse, as the home page feature cards do. The lift, teal border and gradient top line the tiles already had are unchanged.

## [0.9.0-beta.101] - 2026-11-25

### Changed
- **Home hero: the two panels behind the product card now animate.** They fade in one after the other on page load, then each floats on its own slow rhythm (8s and 10.5s), independently of the analytics chip. Visitors who ask their system for reduced motion see them still.

## [0.9.0-beta.100] - 2026-11-25

### Changed
- **CV or Resume follows the board's setting everywhere on the site.** The knowledge base, feature pages, legal pages and hero copy now write the word with the plugin's `[mjb_doc]` shortcode (plugin 0.9.0-beta.198), so the site says either CV or Resume, never both, and in the right case. Sentences that used both words now use one ("private CVs", "Companies and CVs (including the candidate pages)").
- Shortcodes now run in the feature-page hero, FAQ answers in search data, meta descriptions and knowledge base topic descriptions.
- Searching the site or the docs for "CV" or "resume" still finds articles that use the shortcode.
- If the plugin is switched off, `[mjb_doc]` prints "CV" instead of the raw shortcode.
- Shortcodes and blocks: documents `[mjb_doc]`.

### Unchanged on purpose
- The Document label setting and its feature description still name both words ("Resume or CV"), because that is the choice being described. Screenshot alt text describes what the image shows. Older content kept only for upgrades (`inc/feature-content-v1.php`) is left as it was.

## [0.9.0-beta.99] - 2026-11-25

### Changed
- **Footer copyright line:** centred at every screen size and darker, for better contrast on the gradient. The "Powered by" link is darker still, in medium weight. Any extra footer links below it are centred too. On phones it stays clear of the back-to-top button on both sides, so it stays centred.

## [0.9.0-beta.98] - 2026-11-24

### Changed
- **Footer background:** the hero's aurora gradient, flipped vertically. It rises from the bottom, with the accent orange at the bottom right, fades into white at the top, and has the same slow drift and film grain. The drift stops for visitors who prefer reduced motion.

## [0.9.0-beta.97] - 2026-11-24

### Changed
- Pricing cards: style for a plan's first row ("All features in Free", "All features in Pro"…), in bold with a divider under it, so each paid plan lists only what it adds.

## [0.9.0-beta.96] - 2026-11-24

### Changed
- Email notifications: UTM tags on every link to the site, and the Powered by switch for Pro and Business (plugin 0.9.0-beta.196).

## [0.9.0-beta.95] - 2026-11-24

### Changed
- Email notifications: the {site_link} footer tag, Powered by Modern Job Board, and UTM tags on footer links (plugin 0.9.0-beta.195).

## [0.9.0-beta.94] - 2026-11-24

### Changed
- Email notifications and Admin console: the Email Delivery check in Tools › Health, and the site name as the default sender name (plugin 0.9.0-beta.194).

## [0.9.0-beta.93] - 2026-11-24

### Changed
- Posting and managing jobs: recruiters can delete and restore their jobs from Deleted Jobs (plugin 0.9.0-beta.193).

## [0.9.0-beta.92] - 2026-11-24

### Changed
- Admin console: how Trash, Restore and Delete Permanently work for jobs, applications and companies (plugin 0.9.0-beta.192).

## [0.9.0-beta.91] - 2026-11-24

### Changed
- Companies and careers mode: describes the new company editor (plugin 0.9.0-beta.191).
- Jobs map and promotions: how to choose featured companies (Feature this company, Featured until).

## [0.9.0-beta.90] - 2026-11-24

### Changed
- Settings reference: **Board staff** (was Collaborators): what staff can and can't do, and the Remove button (plugin 0.9.0-beta.190).

## [0.9.0-beta.89] - 2026-11-24

### Changed
- Admin console docs: the jobs console's Recruiter / Posted by column and filter, the Columns menu, and the poster in the CSV export (plugin 0.9.0-beta.189).

## [0.9.0-beta.88] - 2026-11-24

### Changed
- Docs follow plugin 0.9.0-beta.187, which moved the hidden admin pages into the Modern Job Board menus:
  - **Settings reference:** new Branding, Text overrides and Collaborators sections; Blocked submissions in Application Security; the Payments overview; API Keys and Embed widget under Integrations.
  - **Spam protection:** the Blocked submissions list.
  - **The admin console:** Tools now covers partner feeds, the analytics export and the Health tab; Board Health checks background tasks; Shortcodes Setup lists the optional shortcodes.
  - **Import and export:** Tools → Schedules (with partner feeds) and Export Analytics to CSV.
  - **REST API authentication:** a section on API keys, including what a key does and doesn't do.
  - **Shortcodes and blocks:** `[mjb_related_jobs]` described correctly (a list of open jobs, optionally from one category), plus a "Jobs on your blog" section with the advice from the retired Blog + jobs page.
  - Feature pages: Board Health also checks background tasks.

## [0.9.0-beta.87] - 2026-11-23

### Changed
- Ad banner docs point to the new place in the plugin (0.9.0-beta.186): **Settings → Plans & payments → Ad Banners**. Updated in the Jobs map & promotions article (with how positions and `[mjb_ad_banner position="0"]` / `label="Name"` work), the Shortcodes & blocks table, and the feature pages.

## [0.9.0-beta.86] - 2026-11-23

### Changed
- Screenshots are no longer links. The seeded feature pages stop linking the desktop screenshot to its file, and a render filter (`mjb_theme_feature_shot_render()`) drops any link that only opens a screenshot file, so pages saved earlier lose it too. Links to anything else are kept.
- Screenshot addresses carry the file's modification time (`?ver=`), so a replaced screenshot shows at once instead of a cached copy.
- Device screenshots fade in when they come into view: the browser window first, then the phone, a 12px rise over about 0.7 seconds. The page is marked in the head (`mjb_theme_intro_flag()`) so nothing flashes; nothing moves for visitors who prefer less motion, and without JavaScript the screenshots simply show.
- New admin screenshots (Admin Dashboard, Shortcodes Setup, Custom Fields, Resume Privacy, Google Jobs; desktop and phone) and a new phone screenshot of recruiter applications, taken with Modern Job Board 0.9.0-beta.179: the admin bar avatar shows instead of a broken image, the phone tables are cards with icon buttons, and the filter pills wrap.

## [0.9.0-beta.85] - 2026-11-22

### Changed
- "Recruiter MCP" is renamed "AI assistant for recruiters" in the seed copy, matching the feature page title and menu label ("AI Assistant for Recruiters (Business)"): the feature page headings and REST API card, the plans table, the docs article title ("AI assistant for recruiters (MCP)") and its excerpt, the docs home and Integrations topic descriptions, the Recruiter accounts, Introduction, Plans, REST API overview and Authentication docs, About Us and the License & Refund Policy. "MCP" stays where developers need it.
- ChatGPT and Claude can now connect, with the one-click sign-in in Modern Job Board 0.9.0-beta.178. The copy now names ChatGPT alongside Claude and Gemini, and:
  - the feature page's "Which AI assistants can I use?" section, connection steps and "Do recruiters need to be technical?" FAQ describe the one-click sign-in, and a new FAQ explains how to disconnect an assistant
  - the docs article has a "Connect with one-click sign-in" walkthrough (dashboard AI assistant tab, custom connector, sign in, Allow) and the technical details of the OAuth sign-in, and keeps the application-password route for Claude Code and Gemini CLI under "Connect with an application password"
  - the hero text names ChatGPT, Claude or Gemini.

## [0.9.0-beta.84] - 2026-11-22

### Changed
- Recruiter MCP is now explained in plain language wherever it appears, for recruiters as well as developers: recruiters manage their jobs and applications by chatting with an AI assistant such as Claude or Gemini, with example requests, and MCP (Model Context Protocol) is explained as the open standard AI assistants use to work with other systems. Seed copy updated in:
  - the feature page's hero, answer box and FAQ, plus a new "Which AI assistants can I use?" section and a "Do recruiters need to be technical?" FAQ
  - the REST API feature card and the plans table
  - the docs (Recruiter MCP, Recruiter accounts, Introduction, Plans, REST API overview and Authentication)
  - About Us, the License & Refund Policy and the docs index
- The compatibility notes are accurate as of November 2026. Claude Code, Claude Desktop (through a bridge) and Gemini CLI can connect, because they can send the application-password header. ChatGPT and the Claude website cannot connect yet, because they accept only OAuth or no sign-in. The Recruiter MCP guide shows how to build the header and set up Claude Code and Gemini CLI, and says to use plugin 0.9.0-beta.177 or later.
- Code highlighting recognises `claude`, `gemini`, `npx`, `printf` and `base64` commands as shell.

## [0.9.0-beta.83] - 2026-11-22

### Changed
- The code samples on the SEO Ready, REST API, Feeds & Webhooks and Recruiter MCP feature pages now use the same code window as the docs: the slate panel and three-dot bar, the home page's colour coding, and the copy icon with its tooltip. They replace the dark-teal panel and keep their 30rem scroll height. Without JavaScript they show the same slate colours.
- The code window lives in a shared script, `js/code.js`, moved out of `js/kb.js`. It loads only on pages with a Code block. Its strings are now localized as `mjbCode`.
- HTTP samples (a request line, then a JSON body) now colour the body as JSON too.

## [0.9.0-beta.82] - 2026-11-22

### Changed
- Documentation code blocks now look like the home page's code window:
  - The same slate panel and three-dot title bar.
  - The same colour coding: comments grey, keys cyan, strings green, numbers and keywords pink, functions purple.
  - `js/kb.js` works out each block's language from its content: JSON, PHP, JavaScript, shell/curl, HTTP requests and headers, or nginx. Plain URL lists stay plain.
  - All 35 code blocks in the docs are covered. Copying still gives the original text.
- The "Copy" text button is now a copy icon in the title bar. On hover or keyboard focus it shows the plugin's teal pill tooltip ("Copy", styled like `.mjb-icon-btn__tooltip`). After copying, the icon becomes a tick, the tooltip says "Copied" for 1.8 seconds, and screen readers hear "Copied". As in the plugin, the hover tooltip is hidden on touch screens.
- Added a `.screen-reader-text` utility class.

## [0.9.0-beta.81] - 2026-11-22

### Fixed
- FAQ answers could stay part-closed when the page wasn't drawing frames, such as a background tab, because the close waited for the animation's finish event. A timer now completes the close after the slide's duration (480ms) if that event hasn't fired.

## [0.9.0-beta.80] - 2026-11-22

### Changed
- FAQ sections built from Details blocks (`.mjb-fb-faq`, used on all 14 feature pages, the Features page and About Us) now behave like the home page FAQ:
  - Opening an answer closes the one that was open, so only one is open at a time. This also holds when an answer is opened some other way, such as find-in-page.
  - Answers slide open and closed with the home page timing (0.4s, `cubic-bezier(0.16, 1, 0.3, 1)`), and the answer fades in.
  - While an answer closes, the + icon and the border change straight away (class `is-closing`).
  - With reduced motion, answers open and close instantly, still one at a time.
  - Without JavaScript, the Details blocks still open and close as before.

## [0.9.0-beta.79] - 2026-11-21

### Changed
- Content now fills the full width of its block, in line with the content column, instead of stopping short with a gap on the right. Removed caps:
  - page intros under titles (`.mjb-content-hero__intro`, 42rem)
  - the home hero text (`.hero-text` 32rem, and 34rem in `home.css`)
  - the feature hero lead (35rem)
  - feature, About and FAQ headings and paragraphs (46rem)
  - answer-box paragraphs (52rem)
  - legal page bodies (50rem)
  - the KB search box (44rem)
  - KB article bodies, lists, help box and pager (46rem)
  - the CTA band text (34rem; it still has its own column beside the buttons)
  - the footer brand blurb (22rem; unchanged on desktop, where its grid column sets the width)
- Kept, because they are centred and leave no right-hand gap: home section headers, the home FAQ list, the comparison table and the device screenshots.
- A scan of all 37 pages at 1600, 1280, 1024, 768 and 390px widths finds no remaining left-aligned element that is capped narrower than its block.

## [0.9.0-beta.78] - 2026-11-21

### Added
- About Us page (`inc/pages/about-us.html`), created once by the site set-up (option `mjb_theme_page_about`). It uses the same blocks as the feature pages: a hero with the company illustration, an answer box on who is behind Modern Job Board, icon cards on the problems it solves and what we believe in, the Complete Site build steps, company details, an FAQ and the shared call-to-action band. Every product claim is taken from the feature pages and the pricing table. The company facts come from 4mation.digital. Page set-up content can use `{{cta}}` for the call-to-action band.

### Changed
- Footer, Company column: About Us replaces the "Author" link (martinorton.com), in the same position. This is a one-off step (`mjb_theme_site_footer_about()`, option `mjb_theme_footer_about_v1`). If there is no Author link, About Us is added after Contact. On a new site, the footer menu builder adds About Us directly.
- Feature-style pages: a second paragraph, or a short intro paragraph before a card list, step list or table, now gets the same 20px gap as a section heading above its list. No existing feature page uses either pattern, so none of them change.

## [0.9.0-beta.77] - 2026-11-21

### Changed
- Contact form: the Topic dropdown is now the plugin's dropdown instead of the browser's native list. It has a field-style trigger with a chevron that rotates, a floating white menu with a soft shadow, and teal-tinted options on hover and for the selected item. It is a port of the plugin's `enhanceSelect`, with the same keyboard handling: arrows, Home and End, Enter or Space, Escape, Tab, and typing a letter to jump to an option. It uses `aria-activedescendant` and points the label at the trigger. The native `<select>` stays in the form, so posting without JavaScript still works, and it gets the same box and chevron.
- Contact form fields now match the plugin's forms, checked value by value against the registration and login forms in every state: labels, the red required asterisk, the "Optional" pill badge, inputs and textarea (normal, hover, focus, error), error messages, the consent checkbox, and the success and error status boxes with their icons. When the plugin is active, the fields use its tokens (`--mjb-line`, `--mjb-primary` and so on), with the same values as fallbacks.

### Fixed
- The contact form's field CSS was unscoped (`.mjb-field`), so it also restyled the plugin's candidate dashboard fields. All contact form rules are now scoped to `.mjb-contact-form`.

## [0.9.0-beta.76] - 2026-11-21

### Fixed
- Text links now use the site's standard text-link style everywhere: teal, semi-bold, a faint underline that fills in from the left on hover, and darker teal on hover, as on the feature pages. This covers the Contact page (quick links, company details, the consent checkbox), the legal pages, KB articles and the KB help box. Before, each of these had its own plain-underline style. All of them are now one rule in `css/site.css`.

## [0.9.0-beta.75] - 2026-11-21

### Changed
- Contact form: "Your name" is now two required fields, First name and Last name. "Company or website" is now two optional fields, Company and Website. The website field is named `company_url`, because `website` is the honeypot. It takes a bare domain (`example.com`), adds `https://`, and rejects other schemes and addresses without a dot, both in the browser and on the server (`mjb_theme_contact_normalise_url()`).
- Contact messages store `_mjb_contact_first_name`, `_mjb_contact_last_name` and `_mjb_contact_website`. `_mjb_contact_name` keeps the full name, so the admin list and older messages still work. The notification email and the message screen show Company and Website on separate lines.
- The Send button now matches the other call-to-action buttons: same type, 1px border and hover, plus the nudging arrow that speeds up on hover. While sending, the arrow becomes a spinner.
- Contact page: the quick links (Documentation, Live demo, Pricing) have icons in a tinted tile. They use the `mjb-i-{name}` list-item classes, and the editor's icon picker now also works on lists with the class `mjb-contact-links`.
- Contact page, Company details: the new address (Spaces Broadacres, Sandton) and a line saying Modern Job Board is developed by 4Mation Digital®, which replaces the "designed and developed by Martin Orton" line. Links in the contact cards are now underlined in the primary colour.

## [0.9.0-beta.74] - 2026-11-20

### Added
- Navigation progress on every public page (`js/nav-progress.js`, styles in `css/site.css`). When a visitor follows an internal link or sends a form that loads a new page, a thin bar runs along the top of the window (teal to orange). After 150 ms the link or button they used shows a small spinner, which replaces the arrow on call-to-action buttons. The next page completes the bar, so the wait reads as one movement.
- It leaves alone anything another script already handles: AJAX job search, dashboard tabs, the contact form, KB search suggestions. It also skips new-tab links, downloads (including CV links), same-page anchors, clicks with a modifier key, and links or forms marked `data-no-progress`.
- It works with WordPress speculative loading: a page prerendered on hover finishes the bar when it is shown. It resets when a page comes back from the back/forward cache, and gives up after 12 seconds if no new page arrives. With reduced motion the bar jumps rather than glides.

## [0.9.0-beta.73] - 2026-11-20

### Changed
- Theme font style handles renamed to `mjb-theme-fonts` and `mjb-theme-fonts-editor`. The plugin used `mjb-fonts` for its own (Google-hosted) font up to plugin 0.9.0-beta.173, so on job board pages the plugin's file won and the theme's local font was skipped.
- On job board pages, where the plugin (0.9.0-beta.174 and later) loads its own local DM Sans (`mjb-dm-sans`), the theme's font stylesheet is emptied so the font faces are declared once (`mjb_theme_share_plugin_font()`).

### Removed
- The 72 unused DM Sans TTF files in `fonts/` (4.1 MB). The theme uses the variable woff2 files in `fonts/dm-sans/`.

## [0.9.0-beta.72] - 2026-11-20

### Changed
- DM Sans is served from the theme instead of Google Fonts: `css/fonts.css` with the variable font (optical size and weight axes, normal and italic, latin and latin-ext) in `fonts/dm-sans/` (from @fontsource-variable/dm-sans 5.3.0, SIL Open Font License, `fonts/dm-sans/OFL.txt`). Front end, editor styles and editor iframe no longer request fonts.googleapis.com. The handles are now `mjb-fonts` and `mjb-fonts-editor`.
- Footer copyright: "Copyright © {year} Modern Job Board. All rights reserved. Powered by 4Mation Digital®", with 4Mation Digital® linking to https://4mation.digital/ in a new tab (change the address with the `mjb_theme_company_url` filter). Used by both footer layouts. On screens under 1024px the bottom bar keeps clear of the back-to-top button.
- One-off `mjb_theme_site_legal_drop_google_fonts()` (option `mjb_theme_legal_fonts_v1`) removes the Google Fonts item from the published Privacy Policy and Cookie Policy and moves their "Last updated" date to 20 November 2026. The page sources in `inc/pages/` match.

### Notes
- The 72 DM Sans TTF files in `fonts/` (4.1 MB) are not used anywhere; left in place.

## [0.9.0-beta.71] - 2026-11-19

### Added
- Knowledge base at `/docs/`: articles (post type `mjb_kb`, under **Knowledge Base** in wp-admin) grouped in topics (`mjb_kb_topic`, with an order and an icon per topic). URLs: `/docs/{article}/`, `/docs/topic/{topic}/`, and search at `/?s=…&post_type=mjb_kb`.
- 36 articles in 7 topics (Getting started, Running your board, Candidates and recruiters, Monetization, Hosting and security, REST API, Integrations), built from the old single-page documentation and expanded, with facts checked against the plugin code (settings names, admin tabs, hooks, WooCommerce product fields, the Free-plan limit).
- Article template (`single-mjb_kb.php`): breadcrumbs, topic, updated date and reading time; topic navigation (sticky on desktop, a "Browse all topics" toggle on phones); "On this page" with the current section highlighted (1280px and up); previous and next in reading order; a "Still need help?" box linking to the Contact page. Topic (`taxonomy-mjb_kb_topic.php`) and search results (`search-mjb_kb.php`) templates.
- Blocks: Knowledge Base Search (suggests articles as you type), Knowledge Base Topics (a card per topic) and Knowledge Base Articles (reading order, recently updated or A to Z, optionally one topic).
- Code blocks in articles get a Copy button, and shortcodes written inside code are shown, not run. Callouts: paragraphs with the class `mjb-callout mjb-callout-note`, `-tip` or `-warning`.
- One-off `mjb_theme_kb_setup()` (option `mjb_theme_kb_v1`) creates the topics and articles from `inc/kb/`, keeps the old single-page documentation as a draft page ("Documentation (old single page)"), and gives the Documentation page the knowledge base home content. Links to the old page's sections (`/docs/#webhooks`, `/docs/#v2-application-update`, …) are sent to the matching article and section.

### Changed
- `mjb_theme_get_breadcrumbs()` is filterable (`mjb_theme_breadcrumbs`).
- The Documentation page now uses the normal content page layout; only a page still containing the old `docs-shell` markup keeps the full-width layout.
- One-off set-up steps that stop half-way are tried again after 10 minutes instead of staying blocked.

## [0.9.0-beta.70] - 2026-11-19

### Added
- Legal pages, drafted from what the site and plugin actually do: Privacy Policy (POPIA and GDPR), Terms of Use, Cookie Policy, and License & Refund Policy, with 4Mation Digital (Pty) Ltd as the operator and seller. Company details we do not have yet (registration number, physical address, telephone, email) are highlighted placeholders (`<mark class="mjb-todo">`). The Privacy Policy reuses WordPress's draft page (slug `privacy-policy`) and is set as the site's privacy page (Settings → Privacy). These are drafts for legal review before launch.
- Tables in page content with the class `mjb-stack-table` stack into labelled cards on phones (`mjb_theme_site_table_labels()`).
- Legal pages use a narrower reading column and underlined links (`body.mjb-page-legal`).

## [0.9.0-beta.69] - 2026-11-19

### Added
- Contact page (`/contact/`) with a new Contact Form block (`mjb/contact-form`, theme block category): name, email, company or website (optional), topic, message and a consent tick box linked to the Privacy Policy. Recipient, topics, button text and the thank-you message are set in the block sidebar; the recipient defaults to the site admin email and is read on the server, never printed in the page.
- Works without JavaScript (post, redirect back with the result and the fields kept) and with it (`js/contact.js`: inline validation, sends with fetch, shows the result in place).
- Spam protection: hidden honeypot field, signed timestamp (forms sent within 3 seconds of loading, or more than a day later, are refused), and 5 messages per hour per visitor (keyed by a hash, not the IP address).
- Every message is saved under **Contact messages** in wp-admin (private post type `mjb_contact_msg`) with an "Email sent" column, so nothing is lost if mail fails, and a Reply by email button. Messages older than 12 months are deleted by a daily WP-Cron job, as the Privacy Policy states.
- New editor script `blocks/site-editor.js` for the site blocks.

## [0.9.0-beta.68] - 2026-11-19

### Changed
- Footer rebuilt as columns driven by the Footer menu (Appearance → Menus): each top-level item with sub-items is a column (link it to `#` for a plain heading), and a column with more than 8 links spreads over two columns on wide screens. Top-level items without sub-items show in the bottom bar. The tagline under the logo is the site tagline (Settings → General). A footer menu without sub-items keeps the old single-row footer.
- One-off `mjb_theme_site_build_footer_menu()` (option `mjb_theme_footer_menu_v2`) arranges the Footer menu into Features (every feature link from the Primary menu), Resources (Documentation, Developers, Compare, Live Demo), Company (Pricing, Contact, Author) and Legal. The existing Pricing, Documentation and Author links are moved into the columns, not recreated.
- Copyright line: "Modern Job Board, a product of 4Mation Digital (Pty) Ltd. Developed by Martin Orton."
- New `inc/site.php` (loader and one-off page set-up), `inc/footer.php`, `inc/contact.php` and `css/site.css` (footer, contact, legal and knowledge base styles, also loaded in the editor).

## [0.9.0-beta.67] - 2026-11-17

### Fixed
- Home page badge version was still missing. On mjb.local the badge is a `<div class="badge">` in a Custom HTML block, but beta.63's restore and beta.64's version filter only looked for a Paragraph block. New one-off `mjb_theme_restore_home_badge_version_any()` (option `mjb_theme_home_badge_restored_any`) puts " • v0.9.0-beta.104" back exactly where beta.62 removed it, and `mjb_theme_badge_plugin_version()` now also filters Custom HTML blocks, so the badge shows the installed plugin version.

### Changed
- Home hero badge: the pulsing dot is orange (`--accent`, the Featured pill colour) instead of teal, pulse included.

## [0.9.0-beta.66] - 2026-11-17

### Changed
- Phone frame bezel halved (15 to 7.5 units all round). The screen area is unchanged at 370 x 724, so phone screenshots stay the same size; the frame is now 391 x 851 and `.mjb-devices__mobile` uses the new proportions.
- Phone screenshots of the five admin screens retaken with plugin 0.9.0-beta.171, which fixes the admin layout running 40px past the right edge.

## [0.9.0-beta.65] - 2026-11-17

### Changed
- Feature page screenshots are now shown on devices: a desktop screenshot in a browser window with the phone screenshot on top of it, bottom right. On phones (below 640px) only the phone version is shown, since a shrunken desktop screenshot is unreadable there. The frames are SVG backgrounds (`images/frames/desktop.svg`, `images/frames/phone.svg`) and the screenshots are layered over their screen areas by CSS (`.mjb-devices`), so a screenshot is updated by replacing its WebP file only: desktop 16:10 (1920 x 1200 at 1.5x of 1280 x 800) in `images/features/desktop/`, phone 780 x 1526 (2x of 390 x 763) in `images/features/mobile/`.
- New screenshots for all 12 shots, desktop and phone, from plugin 0.9.0-beta.170 (no admin version badge). The wp-admin desktop shots are taken at 1600 x 1000 because the plugin's admin wrapper overflows by 40px below about 1500px wide.
- In the editor each device screenshot is a Group (`mjb-devices`) with two core Image blocks (`mjb-devices__desktop`, `mjb-devices__mobile`) and a caption paragraph; replace either image from the block toolbar. New pattern "Screenshot on desktop and phone".
- One-off `mjb_theme_upgrade_feature_devices()` (option `mjb_theme_feature_devices`) converts each screenshot block that is still exactly as the theme wrote it; edited ones are left and named in a one-time admin notice.

### Fixed
- Relative URLs in `styles.css` now resolve in the block editor (`baseURL` on the editor styles added by `mjb_landing_block_editor_styles()`).

## [0.9.0-beta.64] - 2026-11-17

### Changed
- Home page badge shows the installed plugin's version ("WordPress Plugin • v" + `MJB_VERSION`) instead of the number stored in the page, so it stays current with each plugin release. Done at render (`mjb_theme_badge_plugin_version()`, `render_block_core/paragraph`, paragraphs with the class `badge`); stored content is unchanged. Without the plugin, or if the version is removed from the badge in the editor, the badge is left as stored.

## [0.9.0-beta.63] - 2026-11-17

### Changed
- Home page badge has its version back ("WordPress Plugin • v0.9.0-beta.104"), reversing beta.62. One-off `mjb_theme_restore_home_badge_version()` (option `mjb_theme_home_badge_restored`) re-inserts exactly the text beta.62 removed, only on sites where beta.62 changed the page. beta.62's one-off is removed. The plugin's admin screens stay without a version (plugin 0.9.0-beta.170).

## [0.9.0-beta.62] - 2026-11-17

### Removed
- Plugin version from the badge at the top of the home page ("WordPress Plugin • v0.9.0-beta.104" now reads "WordPress Plugin"). One-off `mjb_theme_remove_home_badge_version()` (option `mjb_theme_home_badge_version`) edits the front page content on the next page load; only the version is removed, and the previous content stays in the page's revisions.

## [0.9.0-beta.61] - 2026-11-16

### Removed
- The 1px rule along the bottom of the content page hero (added in beta.57). The hero shadow from beta.60 stays.

### Changed
- The hero shadow uses only the soft part of the card shadow; its 1px edge read as a line once the rule was gone.

## [0.9.0-beta.60] - 2026-11-16

### Changed
- Content page hero: a soft shadow under its bottom edge, the same shadow as the content cards (answer box), spanning the content width rather than the full page. Cast by `.mjb-content-hero__inner::after` and clipped to the part below the hero; the hero now clips its gradient sideways only (`overflow: clip visible`). Inside `@supports (overflow: clip)`, so older browsers keep the previous look. The 1px rule along the bottom stays.

## [0.9.0-beta.59] - 2026-11-16

### Fixed
- Gutenberg Blocks page (and four other feature pages) rendered with the job board header and layout. beta.58 wrote shortcodes quoted in the copy as `[[mjb_jobs]]`; `has_shortcode()` counts that as a real shortcode, and both the theme and the plugin use it to decide that a page is a job board page. Quoted shortcodes are now stored as `[<strong>mjb_jobs</strong>]` (`mjb_theme_quote_shortcodes()`), which nothing matches; readers still see and can copy `[mjb_jobs]`. One-off `mjb_theme_fix_quoted_shortcodes()` (option `mjb_theme_quoted_shortcodes`) rewrites the affected pages on the next page load; it touches only those tokens, so edited pages are safe.
- Quoted shortcodes in card lists no longer pick up the bold card-title style.

## [0.9.0-beta.58] - 2026-11-16

### Changed
- Body content of all 14 feature pages and the Features page rewritten. Each page is now an ordered list of sections chosen for that feature (answer, real screenshot or code sample, steps, icon cards, reference table, plan, FAQ) instead of one fixed template. No heading, FAQ question or sentence is shared between pages (checked by script), and every claim was re-checked against plugin 0.9.0-beta.167. Seed copy moved from PHP to `inc/feature-content.json`; `inc/feature-content.php` is now the generator.
- Card lists use an icon per item instead of a check mark. The icon is a class on the List Item (`mjb-i-{name}`, masks in `css/list-icons.css`, 112 Lucide icons) and is chosen in the block editor sidebar under "Card icon". New "Icon cards" pattern.
- Feature examples are real screenshots of the plugin (12 WebP files in `images/features/`, core Image blocks with captions) or real request/response samples (core Code blocks) on the SEO, REST API and recruiter MCP pages. Wide screenshots scroll sideways on phones and open full size on tap.
- Reference tables on feature pages size their columns to the content; on phones each row becomes a card and three-column tables label each value with its column heading (`data-label`, added at render).

### Removed
- The "Back to all features" link, and the row it sat in, from every feature page.

### Upgrade
- One-off `mjb_theme_upgrade_feature_bodies()` (option `mjb_theme_feature_bodies_v2`, one-time admin notice) runs on the next page load, no login needed. A page body is replaced only while it is still exactly what beta.57 wrote (`inc/feature-content-v1.php` is kept for that comparison only); bodies edited by hand are left alone and named in the notice. Previous content stays in each page's revisions.

## [0.9.0-beta.57] - 2026-11-15

### Added
- Body content under the hero of all 14 feature pages, written for search and answer engines and sourced from the plugin's readme, docs and code: a direct answer to a "What is..." question, four numbered steps, a list of what is included, which plan includes it (with prices), and four FAQs. The Features page gets an overview before the grid, a plans table and an FAQ after it. Seed copy lives in `inc/feature-content.php`; it is written into each page once as core blocks by `mjb_theme_seed_feature_bodies()` (option `mjb_theme_feature_bodies`, one-time admin notice) and is edited in the block editor from then on. New feature pages with copy get it on creation.
- FAQPage JSON-LD built at render time from the FAQ blocks on the page (`mjb_theme_faq_schema()`), so it always matches the edited content.
- Meta description from the page excerpt when no SEO plugin is active (`mjb_theme_meta_description()`).
- Subtle 1px rule along the bottom of the content page hero.

## [0.9.0-beta.56] - 2026-11-15

### Changed
- Feature page hero: the space above and below the gradient H2 is 40px on desktop (new `--mjb-hero-h2-gap`, 2.5rem). Breadcrumbs to title and text to buttons stay at 60px. Phones unchanged at 32px.

## [0.9.0-beta.55] - 2026-11-15

### Changed
- Content hero spacing: one value, `--mjb-hero-rhythm`, now sets every gap. It equals the visible space between the top bar and the breadcrumbs (hero edge plus the bar's bottom padding, 3.75rem), and is used for breadcrumbs to title, intro to H2, H2 to text and text to buttons. Gaps are measured to the letters (half-leading subtracted). On phones (767px and below) all five gaps, including the one under the top bar, are 2rem.

## [0.9.0-beta.54] - 2026-11-15

### Changed
- Hero gradient mirrored on the home page and on content pages: the accent orange is now top right.
- Feature page hero: the space above the H2 now equals the space between the text and the buttons (1.75rem; 1.4rem on phones). The text column starts at the top of the row instead of being vertically centred.
- Feature page hero H2 uses the same animated teal gradient text as the highlighted words in the home headline.
- Feature illustrations are as wide as the home hero card: the hero uses the same two equal columns and gap as the home hero and the illustration fills its column. The SVG viewBox is tightened so the drawing fills its box.

## [0.9.0-beta.53] - 2026-11-15

### Fixed
- The one-off block conversion (beta.51) and the feature page heroes (beta.52) only ran for a logged-in administrator, so nothing appeared when browsing the site logged out. Both now run on the next page load of any kind. Writes still bypass the HTML save filters and are verified against what was built, and the synced call-to-action pattern is saved the same way.

## [0.9.0-beta.52] - 2026-11-15

### Added
- Feature page hero: under the title and breadcrumbs, a two-column section with a heading (H2), supporting text and two buttons on the left and an animated illustration on the right. It is a core Columns block with the class `mjb-feature-hero`; when it is the first block of a page, `index.php` shows it inside the page hero (`mjb_theme_the_hero_blocks()`) and leaves it out of the body. One column on phones: words and full-width stacked buttons first, a smaller illustration after.
- `inc/feature-art.php` + Feature Illustration block (`mjb/feature-art`): 15 animated inline-SVG illustrations in the site teals and accent orange (job form, search, accounts, private documents, pricing, editor blocks, search visibility, imports, API, alerts, map, dashboard, company pages, AI assistant, job board), chosen in the block sidebar or matched to the page automatically.
- Starting copy for the hero of each of the 14 feature pages (`mjb_theme_feature_hero_copy()`), added once to pages that have no hero yet by `mjb_theme_seed_feature_heroes()` on the first logged-in admin page view; a one-time admin notice reports the count. New feature pages start with the hero.
- Animated icons on call-to-action buttons on the marketing pages: an arrow that nudges forward, or a play symbol that beats on buttons leading to the live demo. Buttons with their own inline SVG animate that icon. Hidden in the top bar below 1200px; not applied under `body.mjb-demo`.
- `mjb-btn-lg` class for larger core Button blocks.

## [0.9.0-beta.51] - 2026-11-15

### Added
- `inc/blocks.php` + `blocks/editor.js`: a Feature Grid block (`mjb/feature-grid`, server-rendered, no build step) and block patterns built from core blocks (call-to-action band, More features, Feature card, Theme buttons). Core Button blocks take the site's button style through the `mjb-btn*` classes. Page excerpts are enabled, so the intro line under a page title is editable in the editor sidebar. The file pair is self-contained and can move into a plugin unchanged.
- `inc/menus.php`: the top bar, mobile menu and footer links are managed under Appearance > Menus (new Footer location, `MJB_Theme_Nav_Walker`). Primary and Footer menus are created once from the previously hard-coded links, only for locations with no menu assigned. Button items use the CSS classes `btn btn-outline btn-sm` / `btn btn-primary btn-sm`.
- Mega menu from the menu editor: any top-level item with sub-items opens a mega menu built from them (label, link, Description or the linked page's excerpt, icon from the matching home feature card). Sub-items with the class `mjb-mega-footer` go in the bottom strip. The Primary menu is created with every feature page as a sub-item of Features.
- `inc/conversion.php`: one-off conversion of generated content into blocks, run on the first logged-in admin page view. Home feature cards get a Buttons block for Learn More; the Features page gets the Feature Grid block and the call-to-action band; each feature page gets the More features section and the band. The band is a synced pattern, so one edit updates every page. Previous content is kept in `_mjb_content_before_blocks` post meta and in revisions; the home page is only changed if its blocks re-serialize byte for byte. A one-time admin notice reports what was changed.
- Comparison table: a first-column icon can be chosen with a class on the label cell (`mjb-icon-coin`, `-server`, `-sliders`, `-card`, `-lock`, `-list`, `-search`, `-users`, `-clock`, `-chart`, `-code`, `-globe`, `-shield`, `-bolt`); row-position defaults remain.

### Changed
- After conversion the theme no longer generates the Learn More buttons, the Features page grid or the More features rows at render time; they are page content.
- `js/mega-menu.js` handles any number of mega menus.

## [0.9.0-beta.50] - 2026-11-15

### Added
- Features page (/features/): grid of feature tiles (icon, title, description, Learn More) plus a call-to-action band, rendered by `mjb_theme_feature_pages_content()` in `inc/feature-pages.php`. Individual feature pages get a "More features" row of three tiles and the same band.
- Mobile menu: Features is now a collapsible group listing every feature page with its icon, plus "All features". The open mobile menu scrolls when it is taller than the screen.

### Changed
- Mega menu icons use the same gradient tile as the home feature icons, and the menu no longer needs the home page to be viewed first: `mjb_theme_get_feature_cards()` builds the card list from the front page content when none is recorded.
- Breadcrumb links use the same hover as the nav and footer links (colour shift, underline growing from the left).
- One-off: the generated bulleted list on the Features page is cleared and the page given an excerpt, only if the content is still exactly the generated list (`mjb_theme_features_page_upgraded` option).

## [0.9.0-beta.49] - 2026-11-14

### Added
- Content page hero (`.mjb-content-hero`, including docs) now has the same aurora gradient as the home hero (appended to `css/styles.css`).
- Breadcrumbs in the content page hero (`mjb_theme_breadcrumbs()` in the new `inc/navigation.php`, called from `index.php`), with BreadcrumbList JSON-LD in the head on singular pages.
- Features mega menu in the top nav: every feature with its icon, title and description, plus links to all features and the live demo. Rendered by `mjb_theme_features_nav_item()` from `header.php` (and attached to the Features item when a Primary menu is assigned). Items come from the front page feature cards, recorded in the `mjb_theme_feature_cards` option by `inc/feature-pages.php`; falls back to the child pages of /features/.
- `js/mega-menu.js`: aria-expanded, Escape to close, tap-to-open on touch, click-outside.

## [0.9.0-beta.48] - 2026-11-14

### Fixed
- Feature card "Learn More" buttons did not appear: beta.47 only looked for Group blocks with a `feature-card` className. `inc/feature-pages.php` now works from the rendered front page HTML via `the_content` (any element with the `feature-card` class), for both the buttons and the page creation, which now runs on `shutdown` after the front page is viewed.

## [0.9.0-beta.47] - 2026-11-14

### Added
- `inc/feature-pages.php`: a "Learn More" button at the bottom left of each home feature card, added server-side via `render_block_core/group`, linking to `/features/{slug}/` where the slug is the card title through `sanitize_title()`.
- The same file creates the pages those links point to: a published "Features" parent page plus one child page per card (title from the card, card description as the excerpt). Runs once per card on the next page load; state is kept in the `mjb_theme_feature_pages` option. Existing pages are never modified and deleted pages are not recreated.

## [0.9.0-beta.46] - 2026-11-14

### Changed
- Home hero: the top-left glow of the background gradient is now the accent orange (`--accent`, `#F97316`, as in the Featured pill) instead of teal.

## [0.9.0-beta.45] - 2026-11-14

### Changed
- Home comparison table: icons beside the first-column labels (CSS masks assigned by row position in `css/home.css`), wider centre column so each Modern Job Board value stays on one line from 1024px up, ticks and the SaaS column left-aligned. Cells compacted on phones.

## [0.9.0-beta.44] - 2026-11-14

### Added
- Top menu: icons left of Features, Docs, Compare, Developers and Pricing (CSS masks keyed on link destination, appended to `css/styles.css`; also shown in the mobile menu). Hidden between 768px and 1099px, where the nav is also tightened so it fits on one line.
- Home: animated feature icons (draw-in on reveal, then a looping motion per icon), floating chart chip beside the hero card, accent underline under the headline highlight.
- `js/home.js` (front page only, `mjb-home-script`): hero card tilts towards the pointer; feature and pricing cards get a pointer spotlight. Skipped on touch devices and with reduced motion.

### Changed
- Home hero and FAQ: dot grid removed; background is now a drifting aurora gradient with light grain.

### Fixed
- Home headline: last letter of the gradient highlight no longer clipped.
- Home: no horizontal overflow from the Developers section on narrow screens.

## [0.9.0-beta.43] - 2026-11-14

### Added
- `css/home.css`: home page polish layer, enqueued on the front page only as `mjb-home-style` and scoped to `body.home`. Same fonts and palette. Layered hero background with dot grid, larger gradient headline, glass product card with a slight tilt, stats merged into one floating card over the hero, centred section headers with pill eyebrows, gradient feature icons and card hover accents, emphasised MJB column in the comparison table, glow behind the code window, gradient-bordered Pro pricing card, textured FAQ band.

### Fixed
- Home hero no longer overflows horizontally on narrow screens (grid columns use `minmax(0, 1fr)`).

## [0.9.0-beta.39] - 2026-08-21

### Changed
- Demo nav Job Seeker / Recruiter controls are icon-only again (no label, no chevron). Green pill tooltips sit to the left of the icons; Login / Register dropdowns are unchanged.

## [0.9.0-beta.38] - 2026-08-19

First GitHub snapshot after the initial commit (2026-07-21, then `0.9.0-beta.4`).

### Added
- Demo nav under `/jobs/` with job-seeker and recruiter Login / Register dropdowns; logo links to the marketing root.
- Docs page: sidebar TOC / reference shell.
- Landing CSS: hero job-preview card, comparison table, feature grids, DM Sans.

### Changed
- Footer GitHub link replaced with in-site Pricing.
- Demo URLs for companies, blog, post-a-job, and dashboards nest under `/jobs/`.
