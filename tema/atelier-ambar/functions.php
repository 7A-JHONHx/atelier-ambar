<?php
if (!defined('ABSPATH')) exit;
add_action('after_setup_theme', function () {
 add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('woocommerce'); add_theme_support('html5', ['search-form','gallery','caption','style','script']);
});
add_action('wp_enqueue_scripts', function () { wp_enqueue_style('ambar', get_stylesheet_uri(), [], '1.0.0'); wp_enqueue_script('ambar', get_template_directory_uri().'/catalog.js', [], '1.0.0', true); });
add_filter('woocommerce_is_purchasable', '__return_false', 99);
add_filter('woocommerce_variation_is_purchasable', '__return_false', 99);
add_action('template_redirect', function () {
 if (function_exists('is_cart') && (is_cart() || is_checkout())) { wp_safe_redirect(home_url('/#catalogo')); exit; }
});
add_action('customize_register', function ($wp) {
 $wp->add_section('ambar_loja',['title'=>'Informações da loja','priority'=>30]);
 $fields=[
  'ambar_whatsapp'=>['WhatsApp com DDI e DDD (só números)', '', 'sanitize_text_field'],
  'ambar_endereco'=>['Endereço comercial','Endereço a confirmar','sanitize_text_field'],
  'ambar_horario'=>['Horário de atendimento','Horário a confirmar','sanitize_text_field'],
  'ambar_historia'=>['História da loja','Uma vitrine de moda e perfumaria pensada para quem valoriza estilo e personalidade. Texto demonstrativo, personalizável pela loja.','sanitize_textarea_field'],
  'ambar_demo'=>['Exibir aviso de demonstração',true,'rest_sanitize_boolean']
 ];
 foreach($fields as $key=>$f){$wp->add_setting($key,['default'=>$f[1],'sanitize_callback'=>$f[2]]);$wp->add_control($key,['section'=>'ambar_loja','label'=>$f[0],'type'=>$key==='ambar_demo'?'checkbox':($key==='ambar_historia'?'textarea':'text')]);}
});
function ambar_phone(){return preg_replace('/\D/','',(string)get_theme_mod('ambar_whatsapp',''));}
function ambar_contact($name=''){
 $phone=ambar_phone(); if(strlen($phone)<10 || strlen($phone)>15) return '#contato';
 return 'https://wa.me/'.$phone.'?text='.rawurlencode($name ? 'Olá! Gostaria de saber mais sobre '.$name.'.' : 'Olá! Gostaria de informações sobre a loja.');
}
function ambar_img($filename){return get_template_directory_uri().'/assets/'.$filename;}
function ambar_title(){return get_bloginfo('name') ?: 'Atelier Âmbar';}
