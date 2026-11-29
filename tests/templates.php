<?php
// Run with the PHP version you want to support, against an XE test installation.
$root = getenv('XE_ROOT');
if (!$root || !is_file($root . '/config/config.inc.php')) {
    fwrite(STDERR, "Set XE_ROOT to an XE 1.12 installation containing this theme.\n");
    exit(1);
}
chdir($root);
define('__XE__', true);
require './config/config.inc.php';
$theme = 'helpdesk';
$dirs = array('layouts/' . $theme);
foreach (array('board', 'member', 'communication') as $module) {
    $dirs[] = 'modules/' . $module . '/skins/' . $theme;
}
$count = 0;
$temporary = tempnam(sys_get_temp_dir(), 'xe-layout-');
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        fwrite(STDERR, "Missing component: " . $dir . "\n");
        exit(1);
    }
    foreach (array_merge(glob($dir . '/*.blade.php'), glob($dir . '/*.html')) as $file) {
        $tpl = new Rhymix\Framework\Template(dirname($file), basename($file));
        file_put_contents($temporary, $tpl->parse(file_get_contents($file)));
        $status = 0;
        $binary = defined('PHP_BINARY') ? PHP_BINARY : PHP_BINDIR . '/php';
        exec(escapeshellarg($binary) . ' -l ' . escapeshellarg($temporary) . ' 2>&1', $output, $status);
        if ($status) {
            unlink($temporary);
            fwrite(STDERR, $file . "\n" . implode("\n", $output) . "\n");
            exit(1);
        }
        $output = array();
        $count++;
    }
}
unlink($temporary);
echo $count . ' templates compiled and linted under PHP ' . PHP_VERSION . PHP_EOL;
