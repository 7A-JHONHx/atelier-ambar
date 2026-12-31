<?php
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/image.php';
if (!class_exists('WC_Product_Simple')) throw new Exception('WooCommerce precisa estar ativado.');
update_option('blogname','Atelier Âmbar');
update_option('woocommerce_currency','BRL');
update_option('woocommerce_currency_pos','left_space');
update_option('woocommerce_price_decimal_sep',',');
update_option('woocommerce_price_thousand_sep','.');
update_option('blogdescription','Moda e perfumaria | Demonstração');
set_theme_mod('ambar_demo',true);
$data=json_decode(file_get_contents(get_template_directory().'/demo-products.json'),true);
foreach(['perfumes'=>'Perfumes','roupas'=>'Roupas'] as $slug=>$label){if(!term_exists($slug,'product_cat')) wp_insert_term($label,'product_cat',['slug'=>$slug]);}
foreach($data as $i=>$p){$sku='AMBAR-DEMO-'.($i+1);$id=wc_get_product_id_by_sku($sku);$product=$id?wc_get_product($id):new WC_Product_Simple();$product->set_name($p[0]);$product->set_sku($sku);$product->set_status('publish');$product->set_catalog_visibility('visible');$product->set_short_description($p[2]);$product->set_description($p[3]);$product->set_regular_price($p[4]);$category=get_term_by('slug',$p[1],'product_cat');$product->set_category_ids([$category->term_id]);$id=$product->save();update_post_meta($id,'_ambar_demo_image',$p[5]);if(!$product->get_image_id()&&file_exists(get_template_directory().'/assets/'.$p[5])){$bits=wp_upload_bits($p[5],null,file_get_contents(get_template_directory().'/assets/'.$p[5]));if(!$bits['error']){$att=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>$p[0],'post_status'=>'inherit'],$bits['file'],$id);if(!is_wp_error($att)) {wp_update_attachment_metadata($att,wp_generate_attachment_metadata($att,$bits['file']));$product->set_image_id($att);$product->save();}}}}
foreach(['Uma coleção para renovar o seu estilo'=>'Confira inspirações e novidades. Conteúdo demonstrativo, editável no painel.','Fragrâncias que contam histórias'=>'Descubra novas famílias olfativas e peça orientação pelo atendimento. Conteúdo demonstrativo.'] as $title=>$body){if(!get_page_by_title($title,OBJECT,'post'))wp_insert_post(['post_title'=>$title,'post_content'=>$body,'post_status'=>'publish','post_type'=>'post']);}
echo "DEMO_OK\n";
