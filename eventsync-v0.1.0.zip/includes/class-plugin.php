<?php
if(!defined('ABSPATH')) exit;
class ES_Plugin{
 private static $i;
 public static function instance(){ return self::$i ??= new self(); }
 private function __construct(){
   add_action('init',[$this,'register_post_type']);
 }
 public function register_post_type(){
   register_post_type('es_event',[
     'label'=>'Events',
     'public'=>true,
     'show_in_rest'=>true,
     'supports'=>['title','editor','excerpt','thumbnail','revisions']
   ]);
 }
}
