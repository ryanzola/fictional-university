<?php
function university_post_types() {
  // Campus Post Type
  register_post_type('campus', array(
    'capability_type' => 'campus',
    'map_meta_cap' => true,
    'show_in_rest' => true,
    'supports' => array('title', 'editor', 'excerpt'),
    'rewrite' => array('slug' => 'campuses'),
    'has_archive' => true,
    'public' => true,
    'labels' => array(
      'name' => 'Campuses',
      'add_new_item' => 'Add New Campus',
      'edit_item' => 'Edit Campus',
      'all_items' => 'All Campuses',
      'singular_name' => 'Campus'
    ),
    'menu_icon' => 'dashicons-location-alt'
  ));

  // event post type
  register_post_type('event', array(
    'has_archive' => true,
    'rewrite' => array('slug' => 'events'),
    'capability_type' => 'event',
    'map_meta_cap' => true,
    'supports' => array('title', 'editor', 'excerpt'),
    'show_in_rest' => true,
    'public' => true,
    'menu_icon' => 'dashicons-calendar',
    'labels' => array(
      'name' => 'Events',
      'add_new_item' => 'Add Event',
      'edit_item' => 'Edit Event',
      'all_items' => 'All Events',
      'singular_name' => 'Event',
      'not_found' => 'No event found',
      'not_found_in_trash' => 'No event found in trash',
      'search_items' => 'Search Events',
      'archives' => 'Event Archives',
      'attributes' => 'Event Attributes',
      'insert_into_item' => 'Insert into event',
      'uploaded_to_this_item' => 'Uploaded to this event',
      'items_list_navigation' => 'Events navigation',
      'items_list' => 'Events list',
      'item_published' => 'Event published.',
      'item_updated' => 'Event updated.',
      'item_link' => 'Event Link',
      'item_link_description' => 'A link to an event.'
    )
  ));

  // program post type
  register_post_type('program', array(
    'has_archive' => true,
    'rewrite' => array('slug' => 'programs'),
    'supports' => array('title'),
    'show_in_rest' => true,
    'public' => true,
    'menu_icon' => 'dashicons-awards',
    'labels' => array(
      'name' => 'Programs',
      'add_new_item' => 'Add Program',
      'edit_item' => 'Edit Program',
      'all_items' => 'All Programs',
      'singular_name' => 'Program',
      'not_found' => 'No program found',
      'not_found_in_trash' => 'No program found in trash',
      'search_items' => 'Search Programs',
      'archives' => 'Program Archives',
      'attributes' => 'Program Attributes',
      'insert_into_item' => 'Insert into program',
      'uploaded_to_this_item' => 'Uploaded to this program',
      'items_list_navigation' => 'Programs navigation',
      'items_list' => 'Programs list',
      'item_published' => 'Program published.',
      'item_updated' => 'Program updated.',
      'item_link' => 'Program Link',
      'item_link_description' => 'A link to an program.'
    )
  ));

  // professor post type
  register_post_type('professor', array(
    'show_in_rest' => true,
    'supports' => array('title', 'editor', 'thumbnail'),
    'public' => true,
    'menu_icon' => 'dashicons-welcome-learn-more',
    'labels' => array(
      'name' => 'Professors',
      'add_new_item' => 'Add Professor',
      'edit_item' => 'Edit Professor',
      'all_items' => 'All Professors',
      'singular_name' => 'Professor',
      'not_found' => 'No professor found',
      'not_found_in_trash' => 'No professor found in trash',
      'search_items' => 'Search Professors',
      'archives' => 'Professor Archives',
      'attributes' => 'Professor Attributes',
      'insert_into_item' => 'Insert into professor',
      'uploaded_to_this_item' => 'Uploaded to this professor',
      'items_list_navigation' => 'Professors navigation',
      'items_list' => 'Professors list',
      'item_published' => 'Professor published.',
      'item_updated' => 'Professor updated.',
      'item_link' => 'Professor Link',
      'item_link_description' => 'A link to an professor.'
    )
  ));

  // notes post type
  register_post_type('note', array(
    'capability_type' => 'note',
    'map_meta_cap' => true,
    'show_in_rest' => true,
    'supports' => array('title', 'editor'),
    'public' => false,
    'show_ui' => true,
    'menu_icon' => 'dashicons-welcome-write-blog',
    'labels' => array(
      'name' => 'Notes',
      'add_new_item' => 'Add Note',
      'edit_item' => 'Edit Note',
      'all_items' => 'All Notes',
      'singular_name' => 'Note',
      'not_found' => 'No note found',
      'not_found_in_trash' => 'No note found in trash',
      'search_items' => 'Search Notes',
      'archives' => 'Note Archives',
      'attributes' => 'Note Attributes',
      'insert_into_item' => 'Insert into note',
      'uploaded_to_this_item' => 'Uploaded to this note',
      'items_list_navigation' => 'Notes navigation',
      'items_list' => 'Notes list',
      'item_published' => 'Note published.',
      'item_updated' => 'Note updated.',
      'item_link' => 'Note Link',
      'item_link_description' => 'A link to a note.'
    )
  ));

  // like post type
  register_post_type('like', array(
    'supports' => array('title'),
    'public' => false,
    'show_ui' => true,
    'menu_icon' => 'dashicons-heart',
    'labels' => array(
      'name' => 'Likes',
      'add_new_item' => 'Add Like',
      'edit_item' => 'Edit Like',
      'all_items' => 'All Likes',
      'singular_name' => 'Like',
      'not_found' => 'No like found',
      'not_found_in_trash' => 'No like found in trash',
      'search_items' => 'Search Likes',
      'archives' => 'Like Archives',
      'attributes' => 'Like Attributes',
      'insert_into_item' => 'Insert into like',
      'uploaded_to_this_item' => 'Uploaded to this like',
      'items_list_navigation' => 'Likes navigation',
      'items_list' => 'Likes list',
      'item_published' => 'Like published.',
      'item_updated' => 'Like updated.',
      'item_link' => 'Like Link',
      'item_link_description' => 'A link to a like.'
    )
  ));
};

add_action('init', 'university_post_types');
