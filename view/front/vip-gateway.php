<?php
function vip_gateway(){
    if (!isset($_POST['plan_id']) || !is_user_logged_in() || empty($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'])) {
        wp_redirect(home_url());
    }
    $vip_setting = get_option('_vip_setting');
    $current_user_info = wp_get_current_user();
    /*$result = Payment::gateway()*/
    $plan_id = intval($_POST['plan_id']);
    $plan = new Plan();
    $plan = $plan->find_by_id( $plan_id );
  
    /*var_dump($plan);*/
    Session::set('user_plan_data',[
        'session_id'=>session_id(),
        'user_id'=>$current_user_info->ID,
        'plan_type'=>$plan->type,
        'first_name'=>$current_user_info->first_name,
        'last_name'=>$current_user_info->last_name,
        'email'=>$current_user_info->user_email,
        'price'=>$plan->price,
        'order_number'=>Helper::orderNumber()
    ]);
   /* var_dump(Session::get('user_plan_data'));*/
   /* Session::unset('user_plan_data');*/
    if(Session::isSetSession('user_plan_data')){
       wp_redirect(home_url($vip_setting['checkout']));
    }else{
        wp_redirect(home_url());
    }
    
}
add_shortcode('vip-gateway','vip_gateway');