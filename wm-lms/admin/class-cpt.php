<?php 

class WM_LMS_CPT{
    function __construct(){
        add_action("init", [ $this,"register_course_post_type"] );
    }

    function register_course_post_type(){   
        register_post_type('chapter', args: [
            'labels' => [ 
                'name' => __('Chapters', 'wm-lms'),
                'singular_name' => __('Chapter', 'wm-lms'),
                'add_new_item' => __('Add New Chapter', 'wm-lms'),
                'edit_item' => __('Edit Chapter', 'wm-lms'),
                'new_item' => __('New Chapter', 'wm-lms'),
                'view_item' => __('View Chapter', 'wm-lms'),
                'search_items' => __('Search Chapters', 'wm-lms'),
                'not_found' => __('No chapters found', 'wm-lms'),
            ],
            'public' => true,
            'has_archive' => true,
            'rewrite' => ['slug' => 'chapter'], 
            'supports' => ['title', 'excerpt' , 'thumbnail'],            
            'menu_icon' => 'dashicons-book-alt',
            'show_in_rest' => true,
        ]);
    }

}

new WM_LMS_CPT();