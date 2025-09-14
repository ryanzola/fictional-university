<?php
require get_theme_file_path('/inc/search-route.php');
require get_theme_file_path('/inc/like-route.php');

function univerity_custom_rest() {
  register_rest_field('post', 'authorName', array(
    'get_callback' => function() {
      return get_the_author();
    }
  ));

  register_rest_field('note', 'userNoteCount', array(
    'get_callback' => function() {
      return count_user_posts(get_current_user_id(), 'note');
    }
  ));
}

add_action('rest_api_init', 'univerity_custom_rest');

function page_banner($args = NULL) {
  if (!isset($args['title'])) {
    $args['title'] = get_the_title();
  }
 
  if (!isset($args['subtitle'])) {
    $args['subtitle'] = get_field('page_banner_subtitle');
  }
 
  if (!isset($args['photo'])) {
    if (get_field('page_banner_background_image') AND !is_archive() AND !is_home() ) {
      $args['photo'] = get_field('page_banner_background_image')['sizes']['pageBanner'];
    } else {
      $args['photo'] = get_theme_file_uri('/images/ocean.jpg');
    }
  }
  ?>

  <div class="page-banner">
    <div class="page-banner__bg-image" style="background-image: url(<?php echo $args['photo']; ?>)"></div>
    <div class="page-banner__content container container--narrow">
      <h1 class="page-banner__title"><?php echo $args['title']; ?></h1>
      <div class="page-banner__intro">
        <p><?php echo $args['subtitle']; ?></p>
      </div>
    </div>
  </div>
<?php }

function fictional_university_files() {
    wp_enqueue_script('main-university-script', get_theme_file_uri('/build/index.js'), array('jquery'), '1.0', true);
    wp_enqueue_style('custom-google-fonts', 'https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i|Roboto:100,300,400,400i,700,700i');
    wp_enqueue_style('font-awesome', 'https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css');
    wp_enqueue_style('university-main-styles', get_theme_file_uri('/build/style-index.css'));
    wp_enqueue_style('university-extra-styles', get_theme_file_uri('/build/index.css'));
    
    wp_localize_script('main-university-script', 'universityData', array(
      'root_url' => get_site_url(),
      'nonce' => wp_create_nonce('wp_rest')
    ));
}

add_action('wp_enqueue_scripts', 'fictional_university_files');

function university_features() {
  register_nav_menu('menuHeaderLocation', 'Header Menu Location');
  register_nav_menu('menufooterLocation1', 'Footer Menu Location 1');
  register_nav_menu('menufooterLocation2', 'Footer Menu Location 2');
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_image_size('professorLandscape', 400, 260, true);
  add_image_size('professorPortrait', 480, 650, true);
  add_image_size('pageBanner', 1500, 350, true);
}

add_action('after_setup_theme', 'university_features');

function university_adjust_queries($query) {
  if(!is_admin() AND is_post_type_archive('program') AND $query->is_main_query()) {
    $query->set('orderby', 'title');
    $query->set('order', 'ASC');
    $query->set('posts_per_page', -1);
  }

  if(!is_admin() AND is_post_type_archive('event') AND $query->is_main_query()) {
    $today = date('Ymd');
    $query->set('meta_key', 'event_date');
    $query->set('order_by', 'meta_value_num');
    $query->set('order', 'ASC');
    $query->set('meta_query', array(
      array(
        'key' => 'event_date',
        'compare' => '>=',
        'value' => $today,
        'type' => 'numeric'
      )
    ));
  }
}

add_action('pre_get_posts', 'university_adjust_queries');

// redirect subscriber accounts out of admin and onto homepage
add_action('admin_init', 'redirect_subs_to_front_end');

function redirect_subs_to_front_end() {
  $our_current_user = wp_get_current_user();
  if(count($our_current_user->roles) == 1 AND $our_current_user->roles[0] == 'subscriber') {
    wp_redirect(site_url("/"));
    exit;
  }
}

// redirect subscriber accounts out of admin and onto homepage
add_action('wp_loaded', 'hide_admin_bar_for_subs');

function hide_admin_bar_for_subs() {
  $our_current_user = wp_get_current_user();
  if(count($our_current_user->roles) == 1 AND $our_current_user->roles[0] == 'subscriber') {
    show_admin_bar(false);
  }
}

// customize login screen
add_filter('login_headerurl', 'our_header_url');

function our_header_url() {
  return esc_url(site_url('/'));
}

add_action('login_enqueue_scripts', 'our_login_css');

function our_login_css() {
  wp_enqueue_style('custom-google-fonts', 'https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i|Roboto:100,300,400,400i,700,700i');
  wp_enqueue_style('font-awesome', 'https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css');
  wp_enqueue_style('university-main-styles', get_theme_file_uri('/build/style-index.css'));
  wp_enqueue_style('university-extra-styles', get_theme_file_uri('/build/index.css'));
}

add_filter('login_headertitle', 'our_login_title');

function our_login_title() {
  return get_bloginfo('name');
}

// force note posts to be private
add_filter('wp_insert_post_data', 'make_note_private', 10, 2);

function make_note_private($data, $postarr) {
  if($data['post_type'] === 'note') {
    if(count_user_posts(get_current_user_id(), 'note') > 4 AND !$postarr['ID']) {
      die("You have reached your note limit.");
    }

    $data['post_title'] = sanitize_text_field($data['post_title']);
    $data['post_content'] = sanitize_textarea_field($data['post_content']);
  }

  if($data['post_type'] === 'note' AND $data['post_status'] !== 'trash') {
    $data['post_status'] = 'private';
  }
  return $data;
}