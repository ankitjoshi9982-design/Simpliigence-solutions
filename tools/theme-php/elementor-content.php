<?php
/**
 * Default wording for the Simpliigence Elementor widgets and pre-built pages.
 * Every string here is taken unchanged from the approved content document.
 */
defined( 'ABSPATH' ) || exit;

function simpliigence_content() {
	static $c = null;
	if ( null !== $c ) {
		return $c;
	}
	$c = array(
		// ---------------- Home
		'hero' => array(
			'eyebrow'         => 'Salesforce licensing, simplified',
			'title'           => 'Get Salesforce licensing',
			'title_highlight' => 'right from the start.',
			'text'            => 'We help businesses figure out which Salesforce licences they need, how many to buy, and how to keep them working for the business year after year.',
			'btn1_text'       => 'Start a conversation',
			'btn1_link'       => '/contact/',
			'btn2_text'       => 'See how we help',
			'btn2_link'       => '#how-we-help',
			'highlights'      => array(
				array( 'label' => 'Fit first:', 'text' => 'Licences chosen around how your teams actually work' ),
				array( 'label' => 'Sized to reality:', 'text' => 'Seats planned around roles, not guesswork' ),
				array( 'label' => 'Always in view:', 'text' => "Clear visibility of what you have and how it's used" ),
			),
			'show_visual'     => 'yes',
		),
		'statement' => array(
			'title' => "Licensing shouldn't be the hard part",
			'text'  => '<p>Salesforce gives you a lot of choice: clouds, editions, add-ons and user types. That flexibility is great. It also means the decisions you make at purchase stick with you for a long time.</p><p>Our job is to make those decisions simple, so your licences fit your business today and still make sense as it grows.</p>',
		),
		'cards' => array(
			'anchor' => 'how-we-help',
			'title'  => 'How we help',
			'items'  => array(
				array( 'icon' => 'target', 'title' => 'Choosing the right licences', 'text' => 'We start with your goals and processes, then match them to the editions, add-ons and user types that fit. You get a clear recommendation and the reasons behind it.' ),
				array( 'icon' => 'users', 'title' => 'Planning the right numbers', 'text' => 'We look at roles, responsibilities and usage to work out how many licences you need, and where a lower-cost licence type does the job just as well.' ),
				array( 'icon' => 'calendar', 'title' => 'Buying and renewing with confidence', 'text' => 'From first purchase to adding seats and renewals, we handle the process and keep key dates on the calendar well ahead of time.' ),
				array( 'icon' => 'pulse', 'title' => 'Keeping licences in good shape', 'text' => 'As people join, move or leave, we keep assignments up to date and share regular insights on usage, so you always know where things stand.' ),
			),
		),
		'steps' => array(
			'title' => 'How it works',
			'items' => array(
				array( 'title' => 'Understand', 'text' => 'We get to know your teams, processes and Salesforce plans.' ),
				array( 'title' => 'Recommend', 'text' => 'You get a clear licensing plan with options and reasoning.' ),
				array( 'title' => 'Support', 'text' => 'We handle purchase and renewals and stay with you as your needs change.' ),
			),
		),
		'band' => array(
			'title' => 'Beyond licensing',
			'text'  => 'Licensing goes better when the platform behind it is set up well. When you need more, we can also help with Salesforce implementation, integration with your other business systems, and ongoing support, all from the same team.',
			'icons' => array( 'layers', 'swap', 'headset' ),
		),
		'cta_home' => array(
			'title'     => 'Have a Salesforce licensing question?',
			'text'      => "Whether you're buying for the first time or taking a fresh look at what you have, we're happy to talk it through.",
			'btn_text'  => 'Get in touch',
			'btn_link'  => '/contact/',
		),

		// ---------------- About
		'about_hero' => array(
			'eyebrow'         => 'About us',
			'title'           => 'We make Salesforce licensing',
			'title_highlight' => 'simple',
			'text'            => 'Simpliigence Solutions is a Bengaluru-based company focused on Salesforce licensing. We help businesses choose, buy and manage their Salesforce licences with clarity and confidence.',
		),
		'split' => array(
			'title' => 'Why we do this',
			'text'  => "<p>Salesforce works best when it's set up around the people using it, and that starts with the licences. When the right people have the right access, teams adopt the platform faster and businesses get more value from what they invest.</p><p>We started Simpliigence Solutions to make that part easy. Clear advice, a simple process and a team that stays with you after the purchase.</p>",
			'icon'  => 'users',
		),
		'principles' => array(
			'title' => 'How we work',
			'items' => array(
				array( 'icon' => 'heart', 'title' => 'Your needs come first', 'text' => 'Every recommendation starts with how your business runs.' ),
				array( 'icon' => 'eye', 'title' => 'We keep it clear', 'text' => 'Plain-language advice, with the reasoning behind each option.' ),
				array( 'icon' => 'trend', 'title' => 'We think long term', 'text' => 'Licence plans that stay right as your teams grow and change.' ),
				array( 'icon' => 'chat', 'title' => 'We stay close', 'text' => 'One team for questions, purchases and renewals.' ),
			),
		),
		'facts' => array(
			'title' => 'Quick facts',
			'items' => array(
				array( 'icon' => 'briefcase', 'label' => 'What we do', 'value' => 'Salesforce licence selection, planning, procurement, renewals and ongoing management' ),
				array( 'icon' => 'pin', 'label' => 'Where we are', 'value' => 'Bengaluru, India' ),
				array( 'icon' => 'users', 'label' => 'Who we work with', 'value' => 'Businesses new to Salesforce and existing Salesforce customers' ),
			),
		),
		'cta_about' => array(
			'title'    => "Let's talk about your Salesforce licensing.",
			'text'     => '',
			'btn_text' => 'Contact us',
			'btn_link' => '/contact/',
		),

		// ---------------- Contact
		'contact_hero' => array(
			'eyebrow'         => 'Contact',
			'title'           => "We'd love to",
			'title_highlight' => 'hear from you',
			'text'            => "Share a few details and we'll get back to you within one business day.",
		),
		'contact' => array(
			'l_name'      => 'Name',
			'l_company'   => 'Company',
			'l_email'     => 'Work email',
			'l_phone'     => 'Phone',
			'l_topic'     => 'What can we help with?',
			'topics'      => "Choosing licences\nPlanning seat numbers\nPurchase or renewal\nReviewing existing licences\nSomething else",
			'l_message'   => 'Message',
			'btn_text'    => 'Send message',
			'direct_title'=> 'Reach us directly',
			'office_label'=> 'Registered office',
			'office'      => 'No. 161, 10th Main, 8th Cross, Indiranagar, Bengaluru, Karnataka, India 560038',
			'email_label' => 'Email',
			'email'       => 'finance_ops@simpliigencesolutions.com',
			'hours_label' => 'Hours',
			'hours'       => 'Monday to Friday, 9:30 AM to 6:30 PM IST',
			'company_title' => 'Company details',
			'company_name'  => 'Simpliigence Solutions Private Limited',
			'cin'           => 'U46510KA2026PTC231144',
			'gstin'         => '29ABVCS6351H1ZL',
		),
	);
	return $c;
}
