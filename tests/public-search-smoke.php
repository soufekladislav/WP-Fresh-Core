<?php
define('ABSPATH', __DIR__);
class WP_Post {
    public $ID=1,$post_status='publish',$post_type='page',$post_password='',$post_content='Public',$post_title='Public';
    public function __construct($fields=array()){foreach($fields as $k=>$v)$this->$k=$v;}
}
function get_option($key,$default=''){return $default;}
function is_post_publicly_viewable($p){return true;}
function get_post_ancestors($p){return $p->ID===8?array(9):array();}
function get_post($id){return new WP_Post(array('ID'=>$id,'post_status'=>'private'));}
function apply_filters($name,$value,$post){return $post->ID!==7;}
function wc_get_page_id($type){return 6;}
function wc_get_product($id){return new class($id) {
    private $id;public function __construct($id){$this->id=$id;}
    public function is_visible(){return $this->id!==4;}
    public function get_catalog_visibility(){return $this->id===5?'hidden':'visible';}
};}
require __DIR__.'/../includes/class-fresh-core-data.php';
function expect($value,$message){if(!$value)throw new RuntimeException($message);}
expect(!Fresh_Core_Data::public_search_enabled(),'default deny');
expect(Fresh_Core_Data::public_search_allowed(new WP_Post()),'published page');
foreach(array(
    array('post_status'=>'draft'),array('post_status'=>'private'),array('post_password'=>'secret'),
    array('post_type'=>'shop_order'),array('post_content'=>'[ar_member]protected[/ar_member]'),
    array('ID'=>4,'post_type'=>'product'),array('ID'=>5,'post_type'=>'product'),array('ID'=>6),
    array('ID'=>7),array('ID'=>8)
) as $fields)expect(!Fresh_Core_Data::public_search_allowed(new WP_Post($fields)),'blocked '.json_encode($fields));
expect(Fresh_Core_Data::public_search_allowed(new WP_Post(array('post_type'=>'product'))),'visible product');
echo "Public search access tests passed\n";
