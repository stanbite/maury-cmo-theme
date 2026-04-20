<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// Theme setup
// ============================================================
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );

    register_nav_menus( [
        'primary'  => 'Primary Navigation',
        'footer_1' => 'Footer — Quick Links',
        'footer_2' => 'Footer — Services',
        'footer_3' => 'Footer — Connect',
        'footer_4' => 'Footer — Legal',
    ] );
} );

// ============================================================
// Enqueue assets
// ============================================================
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=DM+Sans:ital,wght@0,400;0,500;1,400&family=DM+Mono:wght@400;500&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'mcmo-theme',
        get_template_directory_uri() . '/assets/css/theme.css',
        [ 'google-fonts' ],
        wp_get_theme()->get( 'Version' )
    );
    wp_enqueue_script(
        'mcmo-nav',
        get_template_directory_uri() . '/assets/js/nav.js',
        [],
        wp_get_theme()->get( 'Version' ),
        true
    );
} );

// ============================================================
// Nav walker — clean Maury CMO nav HTML
// ============================================================
class MCMO_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<div class="mcmo-dd-menu">';
    }
    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</div>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes     = empty( $item->classes ) ? [] : (array) $item->classes;
        $has_children = $args->walker->has_children;

        // Skip items flagged as nav-cta (handled separately as hardcoded button)
        if ( in_array( 'nav-cta', $classes, true ) ) {
            $this->skip = true;
            return;
        }
        $this->skip = false;

        $li_class = $has_children ? ' class="mcmo-dd"' : '';
        $output  .= "<li{$li_class}>";

        $url   = esc_url( $item->url );
        $title = esc_html( $item->title );

        if ( $has_children ) {
            $output .= "<a href=\"{$url}\">{$title} <i class=\"mcmo-dd-arrow\">&#9660;</i></a>";
        } else {
            $output .= "<a href=\"{$url}\">{$title}</a>";
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( ! empty( $this->skip ) ) return;
        $output .= '</li>';
    }
}

// ============================================================
// Fallback nav (when no menu assigned)
// ============================================================
function mcmo_fallback_nav() {
    echo '<ul class="mcmo-nav-ul" id="mcmoUl">';
    echo '<li class="mcmo-dd"><a href="/services/">How We Work <i class="mcmo-dd-arrow">&#9660;</i></a>';
    echo '<div class="mcmo-dd-menu">';
    echo '<a href="/train/">Train<em>I\'ll teach your team</em></a>';
    echo '<a href="/consult/">Consult<em>I\'ll guide your strategy</em></a>';
    echo '<a href="/deliver/">Deliver<em>My team builds it for you</em></a>';
    echo '</div></li>';
    echo '<li><a href="/portfolio/">Our Work</a></li>';
    echo '<li><a href="/results/">Results</a></li>';
    echo '<li><a href="/about/">About</a></li>';
    echo '<li><a href="/book/">Book</a></li>';
    echo '</ul>';
}

// ============================================================
// Fallback footer nav
// ============================================================
function mcmo_footer_fallback( $col ) {
    $links = [
        'footer_1' => [
            [ '/',           'Home' ],
            [ '/portfolio/', 'Our Work' ],
            [ '/results/',   'Results' ],
            [ '/about/',     'About' ],
            [ '/book/',      'Book' ],
            [ '/audit/',     'Free Diagnosis' ],
        ],
        'footer_2' => [
            [ '/services/',  'How We Work' ],
            [ '/train/',     'Train' ],
            [ '/consult/',   'Consult' ],
            [ '/deliver/',   'Deliver' ],
            [ '/portfolio/', 'Portfolio' ],
        ],
        'footer_3' => [
            [ 'https://ripmediagroup.com',          'RipMediaGroup.com' ],
            [ 'https://linkedin.com/company/rip-media-group', 'LinkedIn' ],
            [ 'https://scripttimer.ai',             'Script Timer AI' ],
            [ 'https://membershipbenefits.club',    'MembershipBenefits.club' ],
            [ '/book/',                             'Book a Call' ],
        ],
        'footer_4' => [
            [ '/privacy-policy/',   'Privacy Policy' ],
            [ '/terms-of-service/', 'Terms of Service' ],
        ],
    ];
    if ( empty( $links[ $col ] ) ) return;
    echo '<ul>';
    foreach ( $links[ $col ] as $l ) {
        printf( '<li><a href="%s">%s</a></li>', esc_url( $l[0] ), esc_html( $l[1] ) );
    }
    echo '</ul>';
}
