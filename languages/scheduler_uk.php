<?php


$dictionary=array(

'SCHEDULER_MODULE_TITLE'=>'Планувальник завдань',
	'SCHEDULER_LOG_CYCLE_START' => 'запущено',
	'SCHEDULER_LOG_CHECKING_TASKS' => 'Перевіряю завдання планувальника...',
	'SCHEDULER_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
/* end module names */



);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
