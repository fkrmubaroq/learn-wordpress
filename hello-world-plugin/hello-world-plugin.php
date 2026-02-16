<?php
/**
 * Plugin Name: Hello World
 * Description: This is our first plugin which create some information wiodget to admin dashboard as well as at admin notice
 * Author: Fikri Mubaroq
 * Version: 1.0
 * Author URI: https://fkrmubaroq.github.io
 * Plugin URI: https://fkrmubaroq.github.io/hello-world
 */

 // Admin Notices

add_action("admin_notices","hw_show_message");

function hw_show_message(){
    // notice-warning, notice-error, notice-info, notice-success
    echo '<div class="notice notice-success is-dismissible"><p>Hello, I am a success a message</p></div>';
}


 // Admin Dashboard Widget
 add_action("wp_dashboard_setup","hw_hello_world_dashboard_widget");
 function hw_hello_world_dashboard_widget(){
    wp_add_dashboard_widget("hw_hello_world","HW - Hello world widget","hw_custom_admin_widget");
}

function hw_custom_admin_widget(){
    echo "This is hello world custom admin widget";
}