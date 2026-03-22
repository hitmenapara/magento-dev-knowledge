<?php
/**
 * Magento 2 Expert Developer Helpers
 * 
 * ⚠️ WARNING: These functions are for DEVELOPMENT only. 
 * Never include these in production as they use exit() and expose internal data.
 */

/**
 * Enhanced Print-and-Die
 * @param mixed $object
 * @param int $exit
 */
function pr($object = "Debug Point Reached", $exit = 1)
{
    if (PHP_SAPI !== 'cli') {
        echo '<pre style="background: #222; color: #0f0; padding: 20px; border-radius: 5px; font-family: monospace; font-size: 14px; border-left: 5px solid #00ff00; margin: 20px 0;">';
    }
    
    if (is_null($object)) {
        echo "NULL";
    } elseif (is_bool($object)) {
        echo $object ? "TRUE" : "FALSE";
    } else {
        print_r($object);
    }

    if (PHP_SAPI !== 'cli') {
        echo '</pre>';
    } else {
        echo PHP_EOL;
    }

    if ($exit) {
        exit();
    }
}

/**
 * Inspect Class/Type
 */
function c($object, $exit = 1)
{
    $type = is_object($object) ? get_class($object) : gettype($object);
    pr("Type/Class: " . $type, $exit);
}

/**
 * Inspect Methods of an Object
 */
function cm($object, $exit = 1)
{
    if (!is_object($object)) {
        pr("Not an object. Type: " . gettype($object), $exit);
    }
    $methods = get_class_methods($object);
    sort($methods);
    pr(["Class" => get_class($object), "Methods" => $methods], $exit);
}

/**
 * Readable Backtrace
 */
function t($exit = 1)
{
    $stacks = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
    $output = [];
    foreach ($stacks as $i => $_stack) {
        $file = $_stack['file'] ?? '[Internal]';
        $line = $_stack['line'] ?? 'N/A';
        $func = $_stack['function'] ?? 'N/A';
        $class = $_stack['class'] ?? '';
        $output[] = "#$i $file:$line -> $class$func()";
    }
    pr($output, $exit);
}

/**
 * Expert Logger (File based)
 * @param mixed $var
 * @param string $filename
 */
function invilog($var, $filename = "logFileName.log", $permission = 'a+')
{
    $filename = (empty($filename)) ? "logFileName.log" : $filename;
    $permission = (empty($permission)) ? "a+" : $permission;
        $om = \Magento\Framework\App\ObjectManager::getInstance();
        $directory = $om->get('\Magento\Framework\Filesystem\DirectoryList');
    $rootPath = $directory->getRoot();
    $file = fopen($rootPath . "/var/log/" . $filename, $permission);
    fwrite($file, json_encode($var) . "\n");
    fclose($file);
}
