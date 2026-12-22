<?php
/**
 * Block: Legal (native Gutenberg).
 *
 * Markup from site/legal.html. Section summaries are the design copy.
 * The dashed notes are still waiting on counsel.
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

$docs = array(
	'privacy' => array(
		'title'   => __( 'Privacy policy', 'maltavisions' ),
		'summary' => __( 'What we collect when you use this site or contact us, why we collect it, and how you can see or delete it.', 'maltavisions' ),
		'sections' => array(
			array( 'title' => 'Who we are', 'text' => 'Who runs this website and how to reach us about your data.' ),
			array( 'title' => 'What we collect', 'text' => 'The details you send through the contact form, and basic technical data from your visit.' ),
			array( 'title' => 'How we use it', 'text' => 'To reply to your enquiry, arrange a call and run this website. Nothing else.' ),
			array( 'title' => 'Cookies and analytics', 'text' => 'Which cookies this site sets, what they do and how to turn them off.' ),
			array( 'title' => 'How long we keep it', 'text' => 'How long enquiries and project emails are stored before they are deleted.' ),
			array( 'title' => 'Your rights', 'text' => 'How to ask for a copy of your data, correct it or have it removed.' ),
		),
	),
	'terms'   => array(
		'title'   => __( 'Terms of service', 'maltavisions' ),
		'summary' => __( 'The rules for using this website. Project work is covered by the written agreement for that project.', 'maltavisions' ),
		'sections' => array(
			array( 'title' => 'Using this website', 'text' => 'What you can and cannot do with the content on this site.' ),
			array( 'title' => 'Our content', 'text' => 'Who owns the text, images and code shown here, including client work shown with permission.' ),
			array( 'title' => 'Links to other sites', 'text' => 'We link to client sites and tools we use, but we are not responsible for their content.' ),
			array( 'title' => 'Liability', 'text' => 'The limits of our responsibility for how this website is used.' ),
			array( 'title' => 'Changes to these terms', 'text' => 'How and when we update these terms, and where to find the latest version.' ),
			array( 'title' => 'Governing law', 'text' => 'Which country’s law applies to these terms.' ),
		),
	),
);
$note = __( '[Legal text for this section, supplied or approved by your legal adviser.]', 'maltavisions' );
?>
<section class="pg-hero lg-hero" aria-labelledby="lg-title">
<div class="mv-wrap">
<p class="pg-eyebrow"><?php echo esc_html__( 'Legal', 'maltavisions' ); ?></p>
<h1 class="pg-h1" id="lg-title"><?php echo esc_html__( 'Privacy policy', 'maltavisions' ); ?></h1>
<div class="lg-switch" role="group" aria-label="<?php echo esc_attr__( 'Choose a document', 'maltavisions' ); ?>">
<button type="button" aria-pressed="true"><?php echo esc_html__( 'Privacy policy', 'maltavisions' ); ?></button>
<button type="button" aria-pressed="false"><?php echo esc_html__( 'Terms of service', 'maltavisions' ); ?></button>
</div>
<p class="lg-meta"><span><b><?php echo esc_html__( 'Last updated:', 'maltavisions' ); ?></b> <em class="pg-ph"><?php echo esc_html__( '[Date]', 'maltavisions' ); ?></em></span><span><b><?php echo esc_html__( 'Applies to:', 'maltavisions' ); ?></b> maltavisions.com</span></p>
</div>
</section>
<?php foreach ( $docs as $key => $doc ) : ?>
<section class="pg-sec pg-sec--paper" data-doc="<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( $doc['title'] ); ?>"<?php echo 'terms' === $key ? ' hidden' : ''; ?>>
<div class="mv-wrap lg-body">
<nav class="lg-toc" aria-label="<?php echo esc_attr__( 'On this page', 'maltavisions' ); ?>">
<p><?php echo esc_html__( 'On this page', 'maltavisions' ); ?></p>
<ol>
<?php foreach ( $doc['sections'] as $i => $section ) : ?>
<li><a href="#<?php echo esc_attr( $key . '-' . ( $i + 1 ) ); ?>"><?php echo esc_html( $section['title'] ); ?></a></li>
<?php endforeach; ?>
</ol>
</nav>
<div class="lg-doc">
<p class="lg-sum"><b><?php echo esc_html__( 'In short', 'maltavisions' ); ?></b><?php echo esc_html( $doc['summary'] ); ?></p>
<?php foreach ( $doc['sections'] as $i => $section ) : ?>
<?php $n = $i + 1; ?>
<section class="lg-sec" id="<?php echo esc_attr( $key . '-' . $n ); ?>" aria-labelledby="<?php echo esc_attr( $key . '-h-' . $n ); ?>">
<h2 id="<?php echo esc_attr( $key . '-h-' . $n ); ?>"><span aria-hidden="true"><?php echo esc_html( mv_num( $n ) ); ?></span><?php echo esc_html( $section['title'] ); ?></h2>
<p><?php echo esc_html( $section['text'] ); ?></p>
<p class="lg-help"><?php echo esc_html( $note ); ?></p>
</section>
<?php endforeach; ?>
<a class="mv-btn mv-btn--ink lg-contact" href="mailto:hello@maltavisions.com"><?php echo esc_html__( 'Questions? hello@maltavisions.com', 'maltavisions' ); ?></a>
</div>
</div>
</section>
<?php endforeach; ?>
