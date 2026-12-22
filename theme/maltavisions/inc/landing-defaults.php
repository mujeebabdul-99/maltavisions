<?php
/**
 * Reference copy for the landing, header, footer and 404 blocks.
 *
 * One source for the front end and the block editor. A saved attribute replaces its key.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Defaults for one native block, or the full map when $key is empty.
 *
 * @param string $key Block key used by the editor (hero, services, …).
 * @return array
 */
function mv_block_defaults( $key = '' ) {
	static $all = null;
	if ( null === $all ) {
		$all = mv_landing_default_map();
	}
	if ( '' === $key ) {
		return $all;
	}
	return isset( $all[ $key ] ) && is_array( $all[ $key ] ) ? $all[ $key ] : array();
}

/**
 * @return array<string, array>
 */
function mv_landing_default_map() {
	return array(
		'hero'         => array(
			'eyebrow'        => 'WordPress & Digital Product Studio',
			'titleLine1'     => 'Websites worth',
			'titleLine2'     => 'exploring.',
			'lede'           => 'MaltaVisions designs and develops custom WordPress websites, WooCommerce stores and digital products for businesses and agencies.',
			'primaryLabel'   => 'Start a project',
			'primaryUrl'     => '/contact/',
			'secondaryLabel' => 'View selected work',
			'secondaryUrl'   => '/portfolios/',
			'stageLabel'     => 'Selected work',
			'projects'       => array(
				array(
					'title'     => 'Fairwave',
					'kind'      => 'Client project',
					'role'      => 'Custom WordPress development · Client-supplied design',
					'href'      => '/portfolio/fair-wave/',
					'linkLabel' => 'View project',
					'tint'      => '#26221d',
					'glow'      => '#a07a4c',
					'glass'     => 0.66,
					'image'     => 'fairwave-home.jpg',
					'imageId'   => 0,
					'width'     => 1800,
					'height'    => 915,
					'alt'       => 'Fairwave homepage: the headline “Local specialty coffee, collected.” over a photo of a coffee farmer walking between banana plants.',
					'focus'     => '38% 0%',
					'start'     => false,
				),
				array(
					'title'     => 'Guardian Angel',
					'kind'      => 'Client project',
					'role'      => 'Custom WordPress theme with ACF flexible content and a kit builder · Client-supplied design',
					'href'      => '/portfolio/guardian-angel/',
					'linkLabel' => 'View project',
					'tint'      => '#241314',
					'glow'      => '#d62b2b',
					'glass'     => 0.8,
					'image'     => 'guardian-angel-home.jpg',
					'imageId'   => 0,
					'width'     => 1800,
					'height'    => 834,
					'alt'       => 'Guardian Angel homepage: the headline “Wearable 360° lights designed for every activity.” beside a hand holding a GA safety light.',
					'focus'     => '30% 0%',
					'start'     => false,
				),
				array(
					'title'     => 'New England Conservatory',
					'kind'      => 'Client project',
					'role'      => 'Custom WordPress features and blocks',
					'href'      => 'https://necmusic.edu/',
					'linkLabel' => 'Visit the site',
					'tint'      => '#211b12',
					'glow'      => '#b08a3e',
					'glass'     => 0.72,
					'image'     => 'nec-home.jpg',
					'imageId'   => 0,
					'width'     => 1800,
					'height'    => 709,
					'alt'       => 'New England Conservatory homepage: the headline “Advance your artistry.” over a photo of students performing in an orchestra.',
					'focus'     => '0% 0%',
					'start'     => true,
				),
			),
		),
		'services'     => array(
			'eyebrow' => 'What we build',
			'title'   => 'What would you like to build?',
			'lede'    => 'A new website, an online store, or functionality built around your business. Choose a starting point to see how we can help.',
			'prompt'  => 'I want to build',
			'tabs'    => array(
				array(
					'chip'         => 'a website',
					'kicker'       => 'Service',
					'title'        => 'WordPress websites',
					'summary'      => 'Launch a new website or rethink the one you have.',
					'description'  => 'Custom WordPress websites that reflect your business and give your team control over everyday content. We can help with a new build, a redesign, or development from an existing design.',
					'ctaLabel'     => 'Discuss a website project',
					'ctaUrl'       => '/contact/',
					'scopeLabel'   => 'Typical scope',
					'scope'        => array(
						'Custom WordPress builds and redesigns.',
						'Editable Gutenberg layouts and blocks.',
						'Development from supplied designs.',
					),
					'relatedLabel' => 'Related work',
					'relatedTitle' => 'Fairwave',
					'relatedUrl'   => '/portfolio/fair-wave/',
					'relatedText'  => 'Custom WordPress development from a client-supplied design.',
				),
				array(
					'chip'         => 'an online store',
					'kicker'       => 'Service',
					'title'        => 'WooCommerce stores',
					'summary'      => 'Create a shopping experience around your products and customers.',
					'description'  => 'WooCommerce stores built around your catalogue, shopping experience and business requirements, with attention to how customers browse and buy.',
					'ctaLabel'     => 'Discuss an online store',
					'ctaUrl'       => '/contact/',
					'scopeLabel'   => 'Typical scope',
					'scope'        => array(
						'Product and shop page layouts.',
						'Cart and checkout experiences.',
						'Store-specific features and integrations.',
					),
					'relatedLabel' => '',
					'relatedTitle' => '',
					'relatedUrl'   => '',
					'relatedText'  => '',
				),
				array(
					'chip'         => 'a custom plugin',
					'kicker'       => 'Service',
					'title'        => 'Custom plugins & integrations',
					'summary'      => 'Add the functionality your business needs.',
					'description'  => 'When an off-the-shelf setup does not cover the task, we develop custom WordPress plugins and integrations around the way your business works.',
					'ctaLabel'     => 'Discuss a custom build',
					'ctaUrl'       => '/contact/',
					'scopeLabel'   => 'Typical scope',
					'scope'        => array(
						'Custom WordPress plugins.',
						'Connections between WordPress and other tools.',
						'Features and workflows tailored to your requirements.',
					),
					'relatedLabel' => 'Related product',
					'relatedTitle' => 'Easy Social Feed',
					'relatedUrl'   => 'https://easysocialfeed.com/',
					'relatedText'  => 'Our own WordPress plugin for embedding social media feeds.',
				),
			),
		),
		'moreServices' => array(
			'eyebrow' => 'Also available',
			'title'   => 'More ways we can help.',
			'lede'    => 'Smaller, focused services alongside websites, stores and plugins.',
			'items'   => array(
				array(
					'icon'  => 'lms',
					'title' => 'Learning platforms',
					'text'  => 'Online courses and member learning, built on LearnDash or LifterLMS.',
					'more'  => 'Ask about LMS',
					'url'   => '/contact/',
				),
				array(
					'icon'  => 'design',
					'title' => 'UX/UI design',
					'text'  => 'Interface design for websites and products, planned so it is ready to build.',
					'more'  => 'Ask about design',
					'url'   => '/contact/',
				),
				array(
					'icon'  => 'care',
					'title' => 'WordPress care',
					'text'  => 'Updates, fixes and improvements for WordPress sites that are already live.',
					'more'  => 'Ask about care',
					'url'   => '/contact/',
				),
			),
		),
		'process'      => array(
			'eyebrow'          => 'How we work',
			'title'            => 'From first message to launch.',
			'lede'             => 'A simple, transparent process, so you always know what happens next and what you will get at each stage.',
			'steps'            => array(
				array(
					'verb'   => 'Talk',
					'title'  => 'Tell us what you need',
					'text'   => 'A short call or a few emails to understand your goals, content and timing.',
					'result' => 'a clear next step',
				),
				array(
					'verb'   => 'Plan',
					'title'  => 'Agree the scope',
					'text'   => 'We map the pages, features and responsibilities, and agree on scope before the build starts.',
					'result' => 'a written scope',
				),
				array(
					'verb'   => 'Build',
					'title'  => 'Develop in stages',
					'text'   => 'We build on a private staging site, so you can review real pages as they come together.',
					'result' => 'regular previews',
				),
				array(
					'verb'   => 'Launch',
					'title'  => 'Go live and hand over',
					'text'   => 'We take the site live, check it carefully, and show your team how to edit it. Ongoing care is available if you want it.',
					'result' => 'a site your team can edit',
				),
			),
			'closeLead'        => 'Not sure where to start?',
			'closeText'        => 'Send a few lines about your project and we will suggest the next step.',
			'closeButtonLabel' => 'Start a project',
			'closeButtonUrl'   => '/contact/',
			'closeEmail'       => 'hello@maltavisions.com',
		),
		'ai'           => array(
			'eyebrow'    => 'AI-assisted websites',
			'title'      => 'AI built into the website, not bolted on.',
			'lede'       => 'We design and develop AI features inside WordPress: assistants that help your users, and workflows that do real work for them.',
			'kicker'     => 'Case study',
			'kickerText' => 'AI-assisted learning platform',
			'caseTitle'  => 'SpecterAI',
			'caseText'   => 'A WordPress learning platform with an AI tutor on its lesson pages and AI evaluation of the solutions students submit. We built it end to end.',
			'rolesLabel' => 'What we did',
			'roles'      => array( 'Design', 'WordPress development', 'AI integration' ),
			'howLabel'   => 'How it works',
			'steps'      => array(
				array(
					'title'      => 'Learn with an AI tutor',
					'text'       => 'A built-in chatbot answers questions right on the lesson page.',
					'stageTitle' => 'Lesson page with AI tutor',
					'stageLabel' => 'Illustration: a student asks the AI tutor a question on a lesson page and gets a simpler explanation.',
				),
				array(
					'title'      => 'Submit a solution',
					'text'       => 'Students send their work for evaluation from the same page.',
					'stageTitle' => 'Submitting a solution',
					'stageLabel' => 'Illustration: a student submits a solution for evaluation.',
				),
				array(
					'title'      => 'Get AI feedback',
					'text'       => 'AI compares each submission with reference solutions hosted on AWS.',
					'stageTitle' => 'AI evaluation',
					'stageLabel' => 'Illustration: the student solution and a reference solution hosted on AWS go to AI evaluation, which returns feedback to the student.',
				),
			),
			'ctaLabel'   => 'Discuss an AI project',
			'ctaUrl'     => '/contact/',
			'stageTag'   => 'Illustration',
			'note'       => 'Illustration of the SpecterAI flow, not a screenshot.',
		),
		'product'      => array(
			'eyebrow'        => 'Our product',
			'title'          => 'Easy Social Feed',
			'lede'           => 'Our own WordPress plugin for embedding social media feeds. We took it over, rebuilt it with a modern look, and continue to develop it.',
			'networksLabel'  => 'Works with',
			'networks'       => array( 'Instagram', 'Facebook', 'YouTube', 'X', 'TikTok' ),
			'tourLabel'      => 'Take a quick look',
			'features'       => array(
				array(
					'label'        => 'All your networks in one grid',
					'captionTitle' => 'One grid.',
					'captionText'  => 'Posts from every connected network sit together in a single social wall.',
					'origin'       => '24% 18%',
					'zoom'         => 1.3,
				),
				array(
					'label'        => 'Let visitors filter by network',
					'captionTitle' => 'Filters.',
					'captionText'  => 'Visitors can switch between All, Instagram, X, YouTube and TikTok.',
					'origin'       => '5% 14%',
					'zoom'         => 2.4,
				),
				array(
					'label'        => 'Edit your wall live, on the page',
					'captionTitle' => 'Live editing.',
					'captionText'  => 'Change the layout and see the wall update right on the page.',
					'origin'       => '100% 14%',
					'zoom'         => 1.6,
				),
			),
			'primaryLabel'   => 'Visit Easy Social Feed',
			'primaryUrl'     => 'https://easysocialfeed.com/',
			'secondaryLabel' => 'View on WordPress.org',
			'secondaryUrl'   => 'https://wordpress.org/plugins/easy-facebook-likebox/',
			'image'          => 'easy-social-feed-wall-editor.jpg',
			'imageId'        => 0,
			'imageAlt'       => 'Easy Social Feed live editor: a social wall with Instagram, X, YouTube and TikTok filters beside layout settings.',
			'width'          => 1800,
			'height'         => 975,
		),
		'faq'          => array(
			'eyebrow'   => 'FAQ',
			'title'     => 'Good to know before we start.',
			'lede'      => 'Quick answers to the questions we hear most. If yours is not here, just ask.',
			'openFirst' => true,
			'items'     => array(
				array(
					'question' => 'Can you build from a design we already have?',
					'answer'   => '<p>Yes. We regularly develop WordPress sites from client-supplied designs, including Figma files. Fairwave and Guardian Angel were both built this way.</p>',
				),
				array(
					'question' => 'Will our team be able to edit the site ourselves?',
					'answer'   => '<p>Yes. We build with editable Gutenberg layouts and blocks, so your team can update everyday content without touching code.</p>',
				),
				array(
					'question' => 'Can you work on our existing WordPress site?',
					'answer'   => '<p>Yes. Alongside new builds and redesigns, we add custom features and blocks to established sites, as we did for New England Conservatory.</p>',
				),
				array(
					'question' => 'Do you build custom plugins?',
					'answer'   => '<p>Yes. When an off-the-shelf plugin does not fit, we build one around your workflow. We also develop our own plugin, <a href="https://easysocialfeed.com/">Easy Social Feed</a>.</p>',
				),
				array(
					'question' => 'Do you offer support after launch?',
					'answer'   => '<p>Yes. Ongoing care and maintenance is available if you want it. We can talk through what you need when the project is ready to launch.</p>',
				),
				array(
					'question' => 'How do we get started?',
					'answer'   => '<p>Send a few lines through the <a href="/contact/">contact form</a> or email <a href="mailto:hello@maltavisions.com">hello@maltavisions.com</a>. We will reply and arrange a call to talk through your project.</p>',
				),
			),
		),
		'contact'      => array(
			'eyebrow' => 'Contact',
			'title'   => 'Let’s talk about your project.',
			'lede'    => 'Tell us a little about what you need. We will reply by email and arrange a call at a time that suits you.',
			'email'   => 'hello@maltavisions.com',
			'formId'  => 0,
		),
		'header'       => array(
			'ctaLabel' => 'Start a project',
			'ctaUrl'   => '',
			'email'    => 'hello@maltavisions.com',
			'menuNote' => 'WordPress websites, custom websites and AI.',
		),
		'footer'       => array(
			'lead'     => 'Have something in mind?',
			'email'    => 'hello@maltavisions.com',
			'blurb'    => 'MaltaVisions designs and develops WordPress websites, WooCommerce stores and digital products.',
			'logoUrl'  => '#top',
			'backLabel'=> 'Back to top',
			'backUrl'  => '#top',
			'navigate' => array(
				array( 'title' => 'Work', 'url' => '/portfolios/' ),
				array( 'title' => 'Services', 'url' => '/our-services/' ),
				array( 'title' => 'Products', 'url' => 'https://easysocialfeed.com/' ),
				array( 'title' => 'About', 'url' => '/about/' ),
				array( 'title' => 'Contact', 'url' => '/contact/' ),
			),
			'legal'    => array(
				array( 'title' => 'Privacy policy', 'url' => '/privacy-policy/' ),
				array( 'title' => 'Terms of service', 'url' => '/privacy-policy/#terms' ),
			),
		),
		'footerInner'  => array(
			'lead'      => 'Have something in mind?',
			'email'     => 'hello@maltavisions.com',
			'blurb'     => 'MaltaVisions designs and develops WordPress websites, custom websites and AI-assisted products.',
			'backLabel' => 'Back to top',
			'backUrl'   => '#main',
		),
		'notFound'     => array(
			'code'      => '404',
			'codeLabel' => 'Page not found',
			'title'     => 'This page took a wrong turn.',
			'text'      => 'The link may be old, or the page has moved. Here are a few places that definitely exist.',
			'hint'      => 'Try one of these',
			'links'     => array(
				array(
					'label' => 'Back to home',
					'url'   => '/',
					'style' => 'primary',
				),
				array(
					'label' => 'See our work',
					'url'   => '/portfolios/',
					'style' => 'ghost',
				),
				array(
					'label' => 'Services',
					'url'   => '/our-services/',
					'style' => 'ghost',
				),
				array(
					'label' => 'Contact us',
					'url'   => '/contact/',
					'style' => 'ghost',
				),
			),
		),
	);
}
