<?php
/**
 * Simpliigence widgets for Elementor (free). Each widget outputs the approved design;
 * all text, links and list items are editable in Elementor's panel.
 */
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

function simpliigence_icon_options() {
	return array(
		'target'    => 'Target',
		'users'     => 'People',
		'calendar'  => 'Calendar',
		'pulse'     => 'Activity',
		'layers'    => 'Layers',
		'swap'      => 'Integration',
		'headset'   => 'Support',
		'heart'     => 'Heart',
		'eye'       => 'Eye',
		'trend'     => 'Growth',
		'chat'      => 'Chat',
		'briefcase' => 'Briefcase',
		'pin'       => 'Location',
		'mail'      => 'Email',
		'clock'     => 'Clock',
		'bell'      => 'Bell',
		'check'     => 'Check',
	);
}

/** Shared helpers for all Simpliigence widgets. */
abstract class Simpliigence_Widget extends Widget_Base {

	public function get_categories() {
		return array( 'simpliigence' );
	}

	public function get_keywords() {
		return array( 'simpliigence', 'section' );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	/** Default wording for this widget (from inc/elementor-content.php). */
	protected function d( $key, $field = null ) {
		$c = simpliigence_content();
		$v = isset( $c[ $key ] ) ? $c[ $key ] : array();
		return null === $field ? $v : ( isset( $v[ $field ] ) ? $v[ $field ] : '' );
	}

	protected function icon( $name, $cls = '' ) {
		$name = preg_match( '/^[a-z-]+$/', (string) $name ) ? $name : 'check';
		return '<svg' . ( $cls ? ' class="' . esc_attr( $cls ) . '"' : '' ) . ' aria-hidden="true" focusable="false"><use href="#i-' . esc_attr( $name ) . '"/></svg>';
	}

	protected function link_attr( $url_setting ) {
		$url = is_array( $url_setting ) && ! empty( $url_setting['url'] ) ? $url_setting['url'] : '#';
		$out = ' href="' . esc_url( $url ) . '"';
		if ( ! empty( $url_setting['is_external'] ) ) {
			$out .= ' target="_blank" rel="noopener' . ( ! empty( $url_setting['nofollow'] ) ? ' nofollow' : '' ) . '"';
		} elseif ( ! empty( $url_setting['nofollow'] ) ) {
			$out .= ' rel="nofollow"';
		}
		return $out;
	}

	protected function start( $label = 'Content' ) {
		$this->start_controls_section( 'content', array( 'label' => $label, 'tab' => Controls_Manager::TAB_CONTENT ) );
	}

	protected function text( $id, $label, $default, $type = Controls_Manager::TEXT, $extra = array() ) {
		$this->add_control( $id, array_merge( array(
			'label'       => $label,
			'type'        => $type,
			'default'     => $default,
			'label_block' => true,
			'dynamic'     => array( 'active' => false ),
		), $extra ) );
	}

	protected function url( $id, $label, $default ) {
		$this->add_control( $id, array(
			'label'   => $label,
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => $default ),
			'dynamic' => array( 'active' => false ),
		) );
	}

	/** Heading with an optional highlighted (gradient) ending. */
	protected function title_html( $s, $tag, $class, $id_attr = '' ) {
		$out = '<' . $tag . ' class="' . esc_attr( $class ) . '"' . $id_attr . '>' . esc_html( $s['title'] );
		if ( ! empty( $s['title_highlight'] ) ) {
			$out .= ' <span class="grad-text">' . esc_html( $s['title_highlight'] ) . '</span>';
		}
		return $out . '</' . $tag . '>';
	}

	protected function uid( $prefix ) {
		return $prefix . '-' . $this->get_id();
	}
}

/* ------------------------------------------------------------------ Hero (home) */
class Simpliigence_Hero_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-hero'; }
	public function get_title() { return 'Simpliigence: Hero'; }
	public function get_icon() { return 'eicon-header'; }

	protected function register_controls() {
		$d = $this->d( 'hero' );
		$this->start();
		$this->text( 'eyebrow', 'Small label above headline', $d['eyebrow'] );
		$this->text( 'title', 'Headline', $d['title'], Controls_Manager::TEXTAREA, array( 'rows' => 2 ) );
		$this->text( 'title_highlight', 'Headline ending (blue gradient)', $d['title_highlight'] );
		$this->text( 'text', 'Subheadline', $d['text'], Controls_Manager::TEXTAREA, array( 'rows' => 4 ) );
		$this->text( 'btn1_text', 'Main button text', $d['btn1_text'] );
		$this->url( 'btn1_link', 'Main button link', $d['btn1_link'] );
		$this->text( 'btn2_text', 'Second button text', $d['btn2_text'] );
		$this->url( 'btn2_link', 'Second button link', $d['btn2_link'] );
		$r = new Repeater();
		$r->add_control( 'label', array( 'label' => 'Bold label', 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'rows' => 2 ) );
		$this->add_control( 'highlights', array(
			'label'       => 'Highlights',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $d['highlights'],
			'title_field' => '{{{ label }}}',
		) );
		$this->add_control( 'show_visual', array(
			'label'        => 'Show illustration',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => $d['show_visual'],
			'return_value' => 'yes',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'hero-title' );
		echo '<section class="hero" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap hero__grid' . ( 'yes' === $s['show_visual'] ? '' : ' hero__grid--solo' ) . '"><div class="hero__copy">';
		if ( $s['eyebrow'] ) {
			echo '<p class="eyebrow reveal">' . esc_html( $s['eyebrow'] ) . '</p>';
		}
		echo $this->title_html( $s, 'h1', 'display reveal" style="--d:.06s', ' id="' . esc_attr( $id ) . '"' ); // phpcs:ignore
		if ( $s['text'] ) {
			echo '<p class="lead reveal" style="--d:.12s">' . esc_html( $s['text'] ) . '</p>';
		}
		if ( $s['btn1_text'] || $s['btn2_text'] ) {
			echo '<div class="btn-row reveal" style="--d:.18s">';
			if ( $s['btn1_text'] ) {
				echo '<a class="btn btn--primary"' . $this->link_attr( $s['btn1_link'] ) . '>' . esc_html( $s['btn1_text'] ) . ' ' . $this->icon( 'arrow' ) . '</a>'; // phpcs:ignore
			}
			if ( $s['btn2_text'] ) {
				echo '<a class="btn btn--ghost"' . $this->link_attr( $s['btn2_link'] ) . '>' . esc_html( $s['btn2_text'] ) . '</a>'; // phpcs:ignore
			}
			echo '</div>';
		}
		if ( ! empty( $s['highlights'] ) ) {
			echo '<ul class="highlights reveal" style="--d:.24s">';
			foreach ( $s['highlights'] as $h ) {
				echo '<li class="highlight"><span class="highlight__icon">' . $this->icon( 'check' ) . '</span><p>' . ( $h['label'] ? '<strong>' . esc_html( $h['label'] ) . '</strong> ' : '' ) . esc_html( $h['text'] ) . '</p></li>'; // phpcs:ignore
			}
			echo '</ul>';
		}
		echo '</div>';
		if ( 'yes' === $s['show_visual'] ) {
			echo '<div class="hero__visual reveal" style="--d:.2s">' . simpliigence_console_markup() . '</div>'; // phpcs:ignore
		}
		echo '</div></section>';
	}
}

/** Wordless illustration used in the hero. */
function simpliigence_console_markup() {
	$row = function ( $w, $bw, $cls = '' ) {
		return '<div class="bar__row"><span class="sk sk--row"' . ( $w ? ' style="width:' . $w . '"' : '' ) . '></span><span class="sk sk--num"></span><div class="bar' . $cls . '"><i style="--w:' . $bw . '"></i></div></div>';
	};
	return '<figure class="console" aria-hidden="true"><div class="console__inner"><div class="console__bar"><div class="console__dots"><i></i><i></i><i></i></div><span class="sk sk--title"></span><span class="sk-dot"></span></div>'
		. '<div class="console__stats"><div class="stat"><span class="sk sk--label"></span><span class="sk sk--value"></span></div><div class="stat"><span class="sk sk--label"></span><span class="sk sk--value" style="width:46%"></span></div><div class="stat"><span class="sk sk--label"></span><span class="sk sk--value" style="width:52%"></span></div></div>'
		. '<div class="console__panel"><div class="console__panel-head"><span class="sk sk--head"></span><span class="sk sk--label" style="width:22%"></span></div><div class="bars">'
		. $row( '', '95%' ) . $row( '40%', '88%', ' bar--alt' ) . $row( '30%', '76%' ) . $row( '24%', '14%', ' bar--grey' )
		. '</div></div></div><div class="console__float"><span class="console__float-icon"><svg aria-hidden="true" focusable="false"><use href="#i-calendar"/></svg></span><div class="float__lines"><span class="sk sk--head" style="width:120px"></span><span class="sk sk--label" style="width:90px"></span></div></div></figure>';
}

/* ------------------------------------------------------------------ Page hero (inner pages) */
class Simpliigence_Page_Hero_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-page-hero'; }
	public function get_title() { return 'Simpliigence: Page Header'; }
	public function get_icon() { return 'eicon-heading'; }

	protected function register_controls() {
		$d = $this->d( 'about_hero' );
		$this->start();
		$this->text( 'eyebrow', 'Small label above headline', $d['eyebrow'] );
		$this->text( 'title', 'Headline', $d['title'], Controls_Manager::TEXTAREA, array( 'rows' => 2 ) );
		$this->text( 'title_highlight', 'Headline ending (blue gradient)', $d['title_highlight'] );
		$this->text( 'text', 'Intro text', $d['text'], Controls_Manager::TEXTAREA, array( 'rows' => 4 ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'page-title' );
		echo '<section class="page-hero" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap page-hero__inner">';
		if ( $s['eyebrow'] ) {
			echo '<p class="eyebrow reveal">' . esc_html( $s['eyebrow'] ) . '</p>';
		}
		echo $this->title_html( $s, 'h1', 'display reveal" style="--d:.06s', ' id="' . esc_attr( $id ) . '"' ); // phpcs:ignore
		if ( $s['text'] ) {
			echo '<p class="lead reveal" style="--d:.12s">' . esc_html( $s['text'] ) . '</p>';
		}
		echo '</div></section>';
	}
}

/* ------------------------------------------------------------------ Statement: heading left, text right */
class Simpliigence_Statement_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-statement'; }
	public function get_title() { return 'Simpliigence: Heading + Text'; }
	public function get_icon() { return 'eicon-columns'; }

	protected function register_controls() {
		$d = $this->d( 'statement' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$this->text( 'text', 'Text', $d['text'], Controls_Manager::WYSIWYG );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'statement' );
		echo '<section class="section" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap statement"><div class="reveal"><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2></div>';
		echo '<div class="statement__body reveal" style="--d:.1s">' . wp_kses_post( $s['text'] ) . '</div></div></section>';
	}
}

/* ------------------------------------------------------------------ Service cards */
class Simpliigence_Cards_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-cards'; }
	public function get_title() { return 'Simpliigence: Service Cards'; }
	public function get_icon() { return 'eicon-gallery-grid'; }

	protected function register_controls() {
		$d = $this->d( 'cards' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$this->text( 'anchor', 'Section ID (for links like #how-we-help)', $d['anchor'] );
		$r = new Repeater();
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'options' => simpliigence_icon_options(), 'default' => 'target' ) );
		$r->add_control( 'title', array( 'label' => 'Title', 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'rows' => 4 ) );
		$this->add_control( 'items', array(
			'label'       => 'Cards',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $d['items'],
			'title_field' => '{{{ title }}}',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$id     = $this->uid( 'cards' );
		$anchor = $s['anchor'] ? ' id="' . esc_attr( sanitize_title( $s['anchor'] ) ) . '"' : '';
		echo '<section class="section"' . $anchor . ' aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap">'; // phpcs:ignore
		echo '<div class="section-head reveal"><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2></div><div class="cards">';
		foreach ( (array) $s['items'] as $i => $it ) {
			echo '<article class="card reveal"' . ( $i % 2 ? ' style="--d:.08s"' : '' ) . '><div class="card__top"><span class="card__icon">' . $this->icon( $it['icon'] ) . '</span></div>'; // phpcs:ignore
			echo '<h3 class="h3">' . esc_html( $it['title'] ) . '</h3><p>' . esc_html( $it['text'] ) . '</p></article>';
		}
		echo '</div></div></section>';
	}
}

/* ------------------------------------------------------------------ Steps */
class Simpliigence_Steps_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-steps'; }
	public function get_title() { return 'Simpliigence: Steps'; }
	public function get_icon() { return 'eicon-number-field'; }

	protected function register_controls() {
		$d = $this->d( 'steps' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => 'Step title', 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'rows' => 3 ) );
		$this->add_control( 'items', array(
			'label'       => 'Steps',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $d['items'],
			'title_field' => '{{{ title }}}',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'steps' );
		echo '<section class="section" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap"><div class="section-head section-head--center reveal"><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2></div>';
		$n = count( (array) $s['items'] );
		echo '<ol class="steps" style="--cols:' . (int) max( 1, $n ) . '">';
		foreach ( (array) $s['items'] as $i => $it ) {
			echo '<li class="step reveal"' . ( $i ? ' style="--d:' . esc_attr( 0.1 * $i ) . 's"' : '' ) . '><span class="step__num">' . ( $i + 1 ) . '</span><h3 class="h3">' . esc_html( $it['title'] ) . '</h3><p>' . esc_html( $it['text'] ) . '</p></li>';
		}
		echo '</ol></div></section>';
	}
}

/* ------------------------------------------------------------------ Feature band */
class Simpliigence_Band_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-band'; }
	public function get_title() { return 'Simpliigence: Feature Band'; }
	public function get_icon() { return 'eicon-info-box'; }

	protected function register_controls() {
		$d = $this->d( 'band' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$this->text( 'text', 'Text', $d['text'], Controls_Manager::TEXTAREA, array( 'rows' => 6 ) );
		foreach ( array( 1, 2, 3 ) as $n ) {
			$this->add_control( 'icon' . $n, array( 'label' => 'Icon ' . $n, 'type' => Controls_Manager::SELECT, 'options' => array( '' => '— None —' ) + simpliigence_icon_options(), 'default' => $d['icons'][ $n - 1 ] ) );
		}
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'band' );
		echo '<section class="section section--tight" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap"><div class="band reveal"><div><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2>';
		if ( $s['text'] ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		echo '</div><div class="band__art" aria-hidden="true">';
		foreach ( array( 1, 2, 3 ) as $n ) {
			if ( ! empty( $s[ 'icon' . $n ] ) ) {
				echo '<span class="service__icon">' . $this->icon( $s[ 'icon' . $n ] ) . '</span>'; // phpcs:ignore
			}
		}
		echo '</div></div></div></section>';
	}
}

/* ------------------------------------------------------------------ Call to action */
class Simpliigence_CTA_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-cta'; }
	public function get_title() { return 'Simpliigence: Call to Action'; }
	public function get_icon() { return 'eicon-call-to-action'; }

	protected function register_controls() {
		$d = $this->d( 'cta_home' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'], Controls_Manager::TEXTAREA, array( 'rows' => 2 ) );
		$this->text( 'text', 'Text (optional)', $d['text'], Controls_Manager::TEXTAREA, array( 'rows' => 3 ) );
		$this->text( 'btn_text', 'Button text', $d['btn_text'] );
		$this->url( 'btn_link', 'Button link', $d['btn_link'] );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'cta' );
		echo '<section class="section section--tight" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap"><div class="cta reveal"><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2>';
		if ( $s['text'] ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		if ( $s['btn_text'] ) {
			echo '<div class="btn-row"><a class="btn btn--primary"' . $this->link_attr( $s['btn_link'] ) . '>' . esc_html( $s['btn_text'] ) . ' ' . $this->icon( 'arrow' ) . '</a></div>'; // phpcs:ignore
		}
		echo '</div></div></section>';
	}
}

/* ------------------------------------------------------------------ Text + illustration (About) */
class Simpliigence_Split_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-split'; }
	public function get_title() { return 'Simpliigence: Text + Illustration'; }
	public function get_icon() { return 'eicon-image-box'; }

	protected function register_controls() {
		$d = $this->d( 'split' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$this->text( 'text', 'Text', $d['text'], Controls_Manager::WYSIWYG );
		$this->add_control( 'icon', array( 'label' => 'Illustration icon', 'type' => Controls_Manager::SELECT, 'options' => simpliigence_icon_options(), 'default' => $d['icon'] ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'split' );
		echo '<section class="section" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap split"><div class="reveal"><h2 class="h2" id="' . esc_attr( $id ) . '" style="margin:0 0 28px">' . esc_html( $s['title'] ) . '</h2><div class="prose">' . wp_kses_post( $s['text'] ) . '</div></div>';
		echo '<div class="about-art reveal" style="--d:.1s" aria-hidden="true"><span class="about-art__ring"></span><span class="about-art__ring"></span><span class="about-art__ring"></span><span class="about-art__core">' . $this->icon( $s['icon'] ) . '</span></div></div></section>'; // phpcs:ignore
	}
}

/* ------------------------------------------------------------------ Principles (4 small cards) */
class Simpliigence_Principles_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-principles'; }
	public function get_title() { return 'Simpliigence: Small Cards'; }
	public function get_icon() { return 'eicon-apps'; }

	protected function register_controls() {
		$d = $this->d( 'principles' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$r = new Repeater();
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'options' => simpliigence_icon_options(), 'default' => 'heart' ) );
		$r->add_control( 'title', array( 'label' => 'Title', 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'rows' => 3 ) );
		$this->add_control( 'items', array(
			'label'       => 'Cards',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $d['items'],
			'title_field' => '{{{ title }}}',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'principles' );
		echo '<section class="section" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap"><div class="section-head reveal"><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2></div><ul class="principles">';
		foreach ( (array) $s['items'] as $i => $it ) {
			echo '<li class="principle reveal"' . ( $i ? ' style="--d:' . esc_attr( 0.06 * $i ) . 's"' : '' ) . '><span class="principle__icon">' . $this->icon( $it['icon'] ) . '</span><h3>' . esc_html( $it['title'] ) . '</h3><p>' . esc_html( $it['text'] ) . '</p></li>'; // phpcs:ignore
		}
		echo '</ul></div></section>';
	}
}

/* ------------------------------------------------------------------ Facts list */
class Simpliigence_Facts_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-facts'; }
	public function get_title() { return 'Simpliigence: Facts List'; }
	public function get_icon() { return 'eicon-bullet-list'; }

	protected function register_controls() {
		$d = $this->d( 'facts' );
		$this->start();
		$this->text( 'title', 'Heading', $d['title'] );
		$r = new Repeater();
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'options' => simpliigence_icon_options(), 'default' => 'briefcase' ) );
		$r->add_control( 'label', array( 'label' => 'Label', 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$r->add_control( 'value', array( 'label' => 'Value', 'type' => Controls_Manager::TEXTAREA, 'rows' => 2 ) );
		$this->add_control( 'items', array(
			'label'       => 'Rows',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $d['items'],
			'title_field' => '{{{ label }}}',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->uid( 'facts' );
		echo '<section class="section section--tight" aria-labelledby="' . esc_attr( $id ) . '"><div class="wrap"><div class="section-head reveal"><h2 class="h2" id="' . esc_attr( $id ) . '">' . esc_html( $s['title'] ) . '</h2></div><dl class="facts reveal">';
		foreach ( (array) $s['items'] as $it ) {
			echo '<div class="fact"><dt>' . $this->icon( $it['icon'] ) . esc_html( $it['label'] ) . '</dt><dd>' . esc_html( $it['value'] ) . '</dd></div>'; // phpcs:ignore
		}
		echo '</dl></div></section>';
	}
}

/* ------------------------------------------------------------------ Contact form + details */
class Simpliigence_Contact_Widget extends Simpliigence_Widget {
	public function get_name() { return 'sg-contact'; }
	public function get_title() { return 'Simpliigence: Contact Form'; }
	public function get_icon() { return 'eicon-form-horizontal'; }

	/* Never cache: the form carries a per-visitor security token and shows a message after sending. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$d = $this->d( 'contact' );
		$this->start( 'Form' );
		$this->add_control( 'form_note', array(
			'type' => Controls_Manager::RAW_HTML,
			'raw'  => 'Messages are emailed to the address set in <b>Appearance → Customize → Simpliigence Settings</b> and saved under <b>Enquiries</b> in wp-admin.',
			'content_classes' => 'elementor-descriptor',
		) );
		$this->text( 'l_name', 'Name field label', $d['l_name'] );
		$this->text( 'l_company', 'Company field label', $d['l_company'] );
		$this->text( 'l_email', 'Email field label', $d['l_email'] );
		$this->text( 'l_phone', 'Phone field label', $d['l_phone'] );
		$this->text( 'l_topic', 'Dropdown label', $d['l_topic'] );
		$this->text( 'topics', 'Dropdown options (one per line)', $d['topics'], Controls_Manager::TEXTAREA, array( 'rows' => 6 ) );
		$this->text( 'l_message', 'Message field label', $d['l_message'] );
		$this->text( 'btn_text', 'Button text', $d['btn_text'] );
		$this->end_controls_section();

		$this->start_controls_section( 'direct', array( 'label' => 'Contact details', 'tab' => Controls_Manager::TAB_CONTENT ) );
		$this->text( 'direct_title', 'Heading', $d['direct_title'] );
		$this->text( 'office_label', 'Address label', $d['office_label'] );
		$this->text( 'office', 'Address', $d['office'], Controls_Manager::TEXTAREA, array( 'rows' => 3 ) );
		$this->text( 'email_label', 'Email label', $d['email_label'] );
		$this->text( 'email', 'Email address', $d['email'] );
		$this->text( 'hours_label', 'Hours label', $d['hours_label'] );
		$this->text( 'hours', 'Hours', $d['hours'] );
		$this->end_controls_section();

		$this->start_controls_section( 'company', array( 'label' => 'Company details', 'tab' => Controls_Manager::TAB_CONTENT ) );
		$this->text( 'company_title', 'Heading', $d['company_title'] );
		$this->text( 'company_name', 'Company name', $d['company_name'] );
		$this->text( 'cin', 'CIN', $d['cin'] );
		$this->text( 'gstin', 'GSTIN', $d['gstin'] );
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$topics = array_filter( array_map( 'trim', explode( "\n", (string) $s['topics'] ) ) );
		$form   = '<div class="form-card reveal">';
		ob_start();
		simpliigence_contact_notice();
		$form .= ob_get_clean();
		$form .= '<form class="form" id="contact-form" aria-label="Contact" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post" novalidate>'
			. '<input type="hidden" name="action" value="simpliigence_contact">'
			. wp_nonce_field( 'simpliigence_contact', 'simpliigence_nonce', true, false )
			. '<input type="hidden" name="_ts" value="' . esc_attr( time() ) . '">'
			. '<input type="hidden" name="_back" value="' . esc_url( get_permalink() ) . '">'
			. '<div class="hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>';
		$errors = array(
			'name'    => 'Please enter your name.',
			'email'   => 'Please enter a valid email address.',
			'phone'   => 'Please enter a valid phone number.',
			'topic'   => 'Please choose a topic.',
			'message' => 'Please add a short message.',
		);
		$field = function ( $id, $name, $label, $input, $req = false, $full = false ) use ( $errors ) {
			return '<div class="field' . ( $full ? ' field--full' : '' ) . '"><label for="' . $id . '">' . esc_html( $label ) . '</label>' . $input . ( isset( $errors[ $name ] ) ? '<span class="field__error" id="e-' . $name . '">' . esc_html( $errors[ $name ] ) . '</span>' : '' ) . '</div>';
		};
		$form .= $field( 'f-name', 'name', $s['l_name'], '<input class="input" id="f-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name">', true );
		$form .= $field( 'f-company', 'company', $s['l_company'], '<input class="input" id="f-company" name="company" type="text" autocomplete="organization">' );
		$form .= $field( 'f-email', 'email', $s['l_email'], '<input class="input" id="f-email" name="email" type="email" autocomplete="email" inputmode="email" required aria-describedby="e-email">', true );
		$form .= $field( 'f-phone', 'phone', $s['l_phone'], '<input class="input" id="f-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" aria-describedby="e-phone">' );
		$opts  = '';
		foreach ( $topics as $t ) {
			$opts .= '<option>' . esc_html( $t ) . '</option>';
		}
		$form .= $field( 'f-topic', 'topic', $s['l_topic'], '<select class="input" id="f-topic" name="topic" required aria-describedby="e-topic">' . $opts . '</select>', true, true );
		$form .= $field( 'f-message', 'message', $s['l_message'], '<textarea class="input" id="f-message" name="message" rows="5" required aria-describedby="e-message"></textarea>', true, true );
		$form .= '<div class="form__foot"><button class="btn btn--primary" type="submit">' . esc_html( $s['btn_text'] ) . ' ' . $this->icon( 'arrow' ) . '</button></div></form></div>';

		$email = sanitize_email( $s['email'] );
		$info  = '<aside class="info-stack"><section class="info-card reveal" style="--d:.08s"><h2>' . esc_html( $s['direct_title'] ) . '</h2><ul class="info-list">'
			. '<li class="info-item"><span class="info-item__icon">' . $this->icon( 'pin' ) . '</span><div><small>' . esc_html( $s['office_label'] ) . '</small><address>' . esc_html( $s['office'] ) . '</address></div></li>'
			. '<li class="info-item"><span class="info-item__icon">' . $this->icon( 'mail' ) . '</span><div><small>' . esc_html( $s['email_label'] ) . '</small><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></div></li>'
			. '<li class="info-item"><span class="info-item__icon">' . $this->icon( 'clock' ) . '</span><div><small>' . esc_html( $s['hours_label'] ) . '</small><p>' . esc_html( $s['hours'] ) . '</p></div></li>'
			. '</ul></section><section class="info-card company reveal" style="--d:.14s"><h2>' . esc_html( $s['company_title'] ) . '</h2><p class="company__name">' . esc_html( $s['company_name'] ) . '</p><dl>'
			. '<div><dt>CIN</dt><dd>' . esc_html( $s['cin'] ) . '</dd></div><div><dt>GSTIN</dt><dd>' . esc_html( $s['gstin'] ) . '</dd></div></dl></section></aside>';

		echo '<section class="section" style="padding-top:0"><div class="wrap contact-grid">' . $form . $info . '</div></section>'; // phpcs:ignore
	}
}

/* ------------------------------------------------------------------ Registration */
add_action( 'elementor/elements/categories_registered', function ( $manager ) {
	$manager->add_category( 'simpliigence', array( 'title' => 'Simpliigence', 'icon' => 'fa fa-plug' ) );
} );

add_action( 'elementor/widgets/register', function ( $widgets ) {
	foreach ( array( 'Hero', 'Page_Hero', 'Statement', 'Cards', 'Steps', 'Band', 'CTA', 'Split', 'Principles', 'Facts', 'Contact' ) as $w ) {
		$cls = 'Simpliigence_' . $w . '_Widget';
		$widgets->register( new $cls() );
	}
} );
