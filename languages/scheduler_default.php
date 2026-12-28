<?php


$dictionary=array(

'SCHEDULER_MODULE_TITLE'=>'Scheduler',
	'SCHEDULER_LOG_CYCLE_START' => 'running',
	'SCHEDULER_LOG_CHECKING_TASKS' => 'Checking scheduler app tasks...',
	'SCHEDULER_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
/* end module names */



);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
