<?php


$dictionary=array(

'SCHEDULER_MODULE_TITLE'=>'Планировщик',
	'SCHEDULER_LOG_CYCLE_START' => 'запущен',
	'SCHEDULER_LOG_CHECKING_TASKS' => 'Проверяю задачи планировщика...',
	'SCHEDULER_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
/* end module names */



);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
