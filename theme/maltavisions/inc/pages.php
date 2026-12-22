<?php
/**
 * Defaults for the services, contact and plugin pages.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Services pillar panels.
 *
 * @return array
 */
function mv_services_pillars_default() {
	return array(
		array(
			'id'         => 'wp',
			'name'       => 'WordPress',
			'heading'    => 'WordPress, built to last.',
			'summary'    => 'Custom themes, blocks, stores and plugins. Built from your design or ours, and easy for your team to edit.',
			'cta'        => 'Plan a WordPress build',
			'ctaUrl'     => '/contact/',
			'proofLabel' => 'Seen in',
			'proof'      => array(
				array( 'label' => 'Guardian Angel', 'url' => '/portfolio/guardian-angel/', 'placeholder' => false ),
				array( 'label' => 'New England Conservatory', 'url' => 'https://necmusic.edu/', 'placeholder' => false ),
				array( 'label' => 'Fairwave', 'url' => '/portfolio/fair-wave/', 'placeholder' => false ),
			),
			'items'      => array(
				array( 'title' => 'Custom themes and blocks', 'text' => 'Gutenberg blocks and ACF layouts your editors can use without a developer.' ),
				array( 'title' => 'WooCommerce stores', 'text' => 'Product pages, checkout and the extras your shop needs.' ),
				array( 'title' => 'Custom plugins and integrations', 'text' => 'Features built around your workflow, connected to the tools you use.' ),
				array( 'title' => 'Your design, built faithfully', 'text' => 'We work from Figma or your existing files.' ),
				array( 'title' => 'Existing sites', 'text' => 'New features, fixes and speed work on established WordPress sites.' ),
			),
		),
		array(
			'id'         => 'custom',
			'name'       => 'Custom websites',
			'heading'    => 'Custom websites, built around one job.',
			'summary'    => 'When a template will not do, we design and build a site around what it has to achieve, and nothing else.',
			'cta'        => 'Talk about a custom site',
			'ctaUrl'     => '/contact/',
			'proofLabel' => 'Seen in',
			'proof'      => array(
				array( 'label' => 'Amaya Sales', 'url' => '/portfolio/amaya-sales/', 'placeholder' => false ),
				array( 'label' => 'Meals on Wheels', 'url' => '/portfolio/meals-on-wheels/', 'placeholder' => false ),
				array( 'label' => 'Kind of Famous', 'url' => '/portfolio/kind-of-famous/', 'placeholder' => false ),
			),
			'items'      => array(
				array( 'title' => 'UX and UI design', 'text' => 'Flows and screens designed and tested before any code.' ),
				array( 'title' => 'Front-end build', 'text' => 'Fast, accessible pages that hold up on every screen size.' ),
				array( 'title' => 'The right platform', 'text' => 'We recommend the stack that fits the project, not the other way round.' ),
				array( 'title' => 'Performance and accessibility', 'text' => 'Checked as we build, not bolted on at the end.' ),
				array( 'title' => 'Launch and handover', 'text' => 'Hosting, go-live and training for your team.' ),
			),
		),
		array(
			'id'         => 'ai',
			'name'       => 'AI',
			'heading'    => 'AI inside the website, not beside it.',
			'summary'    => 'Assistants, evaluation and automation that work with your own content and data.',
			'cta'        => 'Explore an AI feature',
			'ctaUrl'     => '/contact/',
			'proofLabel' => 'Seen in',
			'proof'      => array(
				array( 'label' => 'SpecterAI', 'url' => '/#ai-title', 'placeholder' => false ),
			),
			'items'      => array(
				array( 'title' => 'AI assistants on your content', 'text' => 'A tutor or helper that answers from your pages and lessons.' ),
				array( 'title' => 'AI evaluation and feedback', 'text' => 'Submissions checked against reference answers, with feedback back to the user.' ),
				array( 'title' => 'AI agents for routine tasks', 'text' => 'Repetitive work handled automatically, with a person in the loop.' ),
				array( 'title' => 'Connected to your data', 'text' => 'Integrations with your storage and services, such as AWS.' ),
				array( 'title' => 'Design to deployment', 'text' => 'From the first sketch to the live feature, in one team.' ),
			),
		),
	);
}

/**
 * Ways-to-work cards.
 *
 * @return array
 */
function mv_ways_to_work_default() {
	return array(
		array(
			'for'    => 'For a new build or redesign',
			'title'  => 'A project',
			'text'   => 'A defined scope, delivered in stages you can review.',
			'points' => array( 'Written scope before we start', 'Staging site for every review', 'Handover and training at launch' ),
			'cta'    => 'Book a call',
			'ctaUrl' => '/contact/',
		),
		array(
			'for'    => 'For a live site',
			'title'  => 'Ongoing care',
			'text'   => 'Updates, fixes and small improvements on a regular schedule.',
			'points' => array( 'Updates and backups handled', 'A set amount of development time', 'One point of contact' ),
			'cta'    => 'Ask about care plans',
			'ctaUrl' => '/contact/',
		),
		array(
			'for'    => 'For agencies',
			'title'  => 'Development partner',
			'text'   => 'Your design, our WordPress build, delivered to your process.',
			'points' => array( 'Builds from Figma or your files', 'Fits your project tools', 'Ongoing capacity when you need it' ),
			'cta'    => 'Talk to us',
			'ctaUrl' => '/contact/',
		),
	);
}

/**
 * Contact page ways in.
 *
 * @return array
 */
function mv_contact_ways_default() {
	return array(
		array(
			'icon'  => 'calendar',
			'title' => 'Book a call',
			'text'  => 'Fill in the short form below. We reply by email and arrange a time that suits you.',
			'href'  => 'tel:+13025389153',
		),
		array(
			'icon'  => 'mail',
			'title' => 'Email us',
			'text'  => 'hello@maltavisions.com. Attach a brief, a Figma link or anything that helps.',
			'href'  => 'mailto:hello@maltavisions.com',
		),
		array(
			'icon'  => 'tool',
			'title' => 'Help with a live site',
			'text'  => 'Updates, fixes or new features for a WordPress site that is already running.',
			'href'  => '/our-services/',
		),
	);
}

/**
 * What happens next.
 *
 * @return array
 */
function mv_next_steps_default() {
	return array(
		array( 'when' => 'Step one', 'title' => 'We reply', 'text' => 'A real reply to your message, with a couple of questions if we need them.' ),
		array( 'when' => 'Step two', 'title' => 'We talk', 'text' => 'A short call to understand your goals, content and timing.' ),
		array( 'when' => 'Step three', 'title' => 'You get a scope', 'text' => 'A written scope of pages, features and next steps, so you can decide.' ),
	);
}

/**
 * Floating Links free-plan features.
 *
 * @return array
 */
function mv_plugin_free_features() {
	return array(
		'Next post link',
		'Previous post link',
		'Random post link',
		'Back to top',
		'Advanced Hardening Features',
		'Go to bottom',
		'Copy current url icon',
		'Post data of next,previous and random',
		'Links to navigate in same category',
		'Show on specific posts and pages',
		'Easily show and hide specific icons',
		'Advanced design settings',
		'Select icon from available lists',
	);
}

/**
 * Floating Links professional features.
 *
 * @return array
 */
function mv_plugin_pro_features() {
	return array(
		'Next post link',
		'Previous post link',
		'Random post link',
		'Back to top',
		'Go to bottom',
		'Copy current url icon',
		'Post data of next,previous and random',
		'Featured image of next,previous and random post',
		'Show on specific posts and pages',
		'Easily show and hide specific icons',
		'Advanced design settings',
		'Select icon from available lists',
		'Reorder the icons position using drag and drop',
		'Hide on load',
		'Show after % scroll from top',
	);
}

/**
 * Floating Links prices. The live page opened on monthly billing for 10 sites.
 *
 * @return array
 */
function mv_plugin_prices_default() {
	return array(
		array( 'billing' => 'monthly', 'sites' => '1', 'was' => '$19.99', 'now' => '$12.99', 'period' => '/ month' ),
		array( 'billing' => 'monthly', 'sites' => '5', 'was' => '$18.99', 'now' => '$15.99', 'period' => '/ month' ),
		array( 'billing' => 'monthly', 'sites' => '10', 'was' => '$29.99', 'now' => '$19.99', 'period' => '/ month' ),
		array( 'billing' => 'annually', 'sites' => '1', 'was' => '$99.99', 'now' => '$79.99', 'period' => '/ year' ),
		array( 'billing' => 'annually', 'sites' => '5', 'was' => '$199.99', 'now' => '$129.99', 'period' => '/ year' ),
		array( 'billing' => 'annually', 'sites' => '10', 'was' => '$299.99', 'now' => '$199.99', 'period' => '/ year' ),
		array( 'billing' => 'lifetime', 'sites' => '1', 'was' => '$299.99', 'now' => '$199.99', 'period' => '/ lifetime' ),
		array( 'billing' => 'lifetime', 'sites' => '5', 'was' => '$499.99', 'now' => '$299.99', 'period' => '/ lifetime' ),
		array( 'billing' => 'lifetime', 'sites' => '10', 'was' => '$999.99', 'now' => '$499.99', 'period' => '/ lifetime' ),
	);
}
