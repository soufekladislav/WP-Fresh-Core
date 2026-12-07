<?php
// Isolated filesystem/WordPress-stub regression test. Run in its own PHP process.
define('ABSPATH', __DIR__);
define('FRESH_CORE_VERSION','test');
$root=sys_get_temp_dir().'/fc-export-test-'.bin2hex(random_bytes(6));
$options=array('fresh_core_static_token'=>str_repeat('t',56));
function wp_upload_dir(){global $root;return array('basedir'=>$root,'baseurl'=>'https://example.test/uploads');}
function get_option($k,$default=false){global $options;return $options[$k]??$default;}
function update_option($k,$v,$autoload=null){global $options;$options[$k]=$v;return true;}
function delete_option($k){global $options;unset($options[$k]);}
function trailingslashit($p){return rtrim($p,'/').'/';}
function wp_mkdir_p($p){return is_dir($p)||mkdir($p,0777,true);}
function wp_json_encode($v,$flags=0){return json_encode($v,$flags);}
function home_url($p){return 'https://example.test'.$p;}
function get_bloginfo($k){return 'Test';}
function rest_url($p){return 'https://example.test/wp-json/'.$p;}
class Fresh_Core_SEO {static function provider(){return 'aioseo';}static function provider_mode(){return 'auto';}static function detected_providers(){return array('aioseo');}static function capabilities(){return array('read'=>true);}}
class Fresh_Core_Auth {static function write_enabled(){return true;}}
class Fresh_Core_Accounting {static function enabled(){return false;}}
class Fresh_Core_Updater {static function product_url(){return 'https://example.test/product';}static function manifest_url(){return 'https://example.test/update.json';}static function auto_enabled(){return false;}}
require __DIR__.'/../includes/class-fresh-core-data.php';
require __DIR__.'/../includes/class-fresh-core-export.php';
require __DIR__.'/../includes/class-fresh-core-batch-export.php';
function check($ok,$msg){if(!$ok)throw new RuntimeException($msg);}
function rm_tree($dir){if(!is_dir($dir))return;foreach(scandir($dir) as $f){if($f==='.'||$f==='..')continue;$p=$dir.'/'.$f;if(is_dir($p))rm_tree($p);else unlink($p);}rmdir($dir);}
try {
    check(Fresh_Core_Export::ensure_dir(),'export directory');
    $dir=Fresh_Core_Export::base_dir();
    check(is_file(dirname($dir).'/.htaccess')&&is_file($dir.'/.htaccess'),'directory listing protection');
    $s=array('id'=>'first','completed'=>1,'total'=>4,'files'=>array(),'seo_items'=>0,'seo_bytes'=>0,'elapsed_ms'=>100,'dirty_start'=>0);
    $append=new ReflectionMethod(Fresh_Core_Batch_Export::class,'seo_append');$append->setAccessible(true);
    $append->invokeArgs(null,array(&$s,array(array('id'=>1)),false));
    $file=$dir.'/snapshots/first/seo/index.json';
    // Simulate an interrupted append after bytes were written but before state was saved.
    file_put_contents($file,',{"id":999}',FILE_APPEND);
    $s['completed']=2;
    $append->invokeArgs(null,array(&$s,array(array('id'=>2)),false));
    $s['completed']=3;
    $append->invokeArgs(null,array(&$s,array(),true));
    $decoded=json_decode(file_get_contents($file),true);
    check(($decoded['items']??null)===array(array('id'=>1),array('id'=>2)),'multi-batch valid JSON, no duplicate on retry');
    check($s['files'][0]['sha256']===hash_file('sha256',$file),'SEO file hash');
    // Include commerce output in the snapshot, as the real worker does.
    $orders=$dir.'/snapshots/first/commerce/orders.json';wp_mkdir_p(dirname($orders));file_put_contents($orders,'{}');
    $s['files'][]=array('file'=>'commerce/orders.json','bytes'=>2,'sha256'=>hash_file('sha256',$orders));
    $publish=new ReflectionMethod(Fresh_Core_Batch_Export::class,'publish');$publish->setAccessible(true);
    $publish->invokeArgs(null,array(&$s));
    $m=json_decode(file_get_contents($dir.'/manifest.json'),true);
    check($m['read_only']===true&&$m['capabilities']['seo_provider']==='aioseo','first manifest metadata');
    check($m['privacy']['user_rows_exposed']===false&&isset($m['updates']),'legacy contract preserved');
    check(strpos($m['commerce']['orders_feed_url'],'/snapshots/first/commerce/orders.json')!==false,'actual snapshot commerce URL');
    check($m['batch_delivery']['status']==='complete','complete delivery');
    check($m['capabilities']['public_search']===false,'public search disabled by default');
    $previous=file_get_contents($dir.'/manifest.json');
    file_put_contents($orders,'broken');
    try{$publish->invokeArgs(null,array(&$s));throw new LogicException('Expected validation failure');}catch(RuntimeException $e){check(strpos($e->getMessage(),'Snapshot validation failed')!==false,'validation failure');}
    check(file_get_contents($dir.'/manifest.json')===$previous,'last valid manifest preserved');
    echo "Batch export smoke passed\n";
} finally {rm_tree($root);}
