<?php
define('ABSPATH', __DIR__);
$post=(object)array('ID'=>12,'post_type'=>'post','post_status'=>'publish','post_password'=>'');
$enabled=true;
$attachment=22;
$image=array('https://example.com/wp-content/image.jpg?a=1&b=2',768,512);
$hooks=array();
function add_action($name,$callback){$GLOBALS['hooks'][$name]=$callback;}
function get_post(){return $GLOBALS['post'];}
function apply_filters($name,$default,$id){return $GLOBALS['enabled'];}
function get_post_thumbnail_id($id){return $GLOBALS['attachment'];}
function wp_attachment_is_image($id){return $id===22;}
function wp_get_attachment_image_src($id,$size){return $GLOBALS['image'];}
function esc_url_raw($url,$protocols){return $url;}
function wp_parse_url($url){return parse_url($url);}
function esc_xml($value){return htmlspecialchars($value,ENT_QUOTES|ENT_XML1,'UTF-8');}
require __DIR__.'/../includes/class-fresh-core-rss.php';
function output(){ob_start();Fresh_Core_RSS::featured_image();return ob_get_clean();}
function check($condition,$message){if(!$condition)throw new RuntimeException($message);}
Fresh_Core_RSS::init();
check(isset($hooks['rss2_item']),'RSS hook missing');
$out=output();
check(strpos($out,'xmlns:media="http://search.yahoo.com/mrss/"')!==false,'Missing namespace');
check(strpos($out,'a=1&amp;b=2')!==false,'URL must be XML escaped');
check(strpos($out,'width="768" height="512"')!==false,'Missing dimensions');
if (function_exists('simplexml_load_string')) {
    $xml=simplexml_load_string('<rss><channel><item>'.$out.'</item></channel></rss>');
    check($xml!==false,'Invalid XML');
    check((string)$xml->channel->item->children('http://search.yahoo.com/mrss/')->thumbnail->attributes()->url===$image[0],'Wrong URL');
}
$post->post_password='secret';check(output()==='','Protected post exposed');$post->post_password='';
$post->post_status='private';check(output()==='','Private post exposed');$post->post_status='publish';
$post->post_type='product';check(output()==='','Non-article feed modified');$post->post_type='post';
$attachment=0;check(output()==='','No thumbnail should be omitted');$attachment=22;
$enabled=false;check(output()==='','Opt-out ignored');$enabled=true;
$image=array('https://user:secret@example.com/image.jpg',1,1);check(output()==='','Credential URL exposed');
$image=array('//example.com/image.jpg',1,1);check(output()==='','Relative URL exposed');
echo "RSS featured image smoke OK\n";
