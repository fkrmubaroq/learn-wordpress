<?php

/**
 * Plugin Name: ShortCode Plugin
 * Description: This is second plugin of this course which goves idea about shortcode basics
 * Author: Fikri Mubaroq
 * Version: 1.0
 * Author URI: https://fkrmubaroq.github.io
 * Plugin URI: https://fkrmubaroq.github.io/hello-world
 */

 // basic shortcode
add_shortcode("message", "sp_show_static_message");
function sp_show_static_message()
{
    // return "Hello I am a simple shortcode message";
    return "<p style='color:red'>asdasd</p>";
}


// shortcode with params
add_shortcode("student","sp_handle_student_data");
function sp_handle_student_data($attributes){
    $attributes = shortcode_atts([
        "name" => "Default Student",
        "email" => "Default email",
    ],$attributes, "student");

    return "<h3>Student Data: {$attributes['name']} - {$attributes['email']}</h3>";
}

// shordcode from database
// method 1
// add_shortcode("list-posts","sp_handle_list_posts");

// method 2
add_shortcode("list-posts","sp_handle_list_posts_wp_query_class");

function sp_handle_list_posts(){
    global $wpdb; // ini global database object di wordpress

    $table_prefix = $wpdb->prefix; // wp_
    $table_name = "{$table_prefix}posts";

    // get post where post_type = 'post' and post_status ='publish'
    $posts = $wpdb->get_results("SELECT post_title, post_date FROM {$table_name} WHERE post_type = 'page' AND post_status='publish'");

    // echo "<pre>".print_r($posts)."</pre>";
    if(count($posts) <= 0) return "No Post found";

    $html = "<ul>";

    foreach($posts as $post){
        $html .= "<li>{$post->post_title} - {$post->post_date}</li>";
    }
    $html .= "</ul>";
    return $html;
}

function sp_handle_list_posts_wp_query_class($attributes){
    $attributes = shortcode_atts([
        "number" => 5,  
    ], $attributes,"list-posts");
    // echo "<pre>".prin_r($attributes,true)."</pre>";

    $query = new WP_Query([
        "posts_per_page" => $attributes['number'],
        "post_type" => "page"
    ]);

    if(!$query->have_posts()) return "No Post found";

    $html = "<ul>";
    while($query->have_posts()){
        $query->the_post();
        $html .= "<li> <a href='". get_the_permalink() ."'>".get_the_title()."</a></li>";
    } 
    $html .= "</ul>";

    return $html;
}
