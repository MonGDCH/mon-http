<?php

declare(strict_types=1);

namespace support\http\command;

use mon\util\File;
use ReflectionClass;
use mon\console\Input;
use mon\console\Output;
use mon\console\Command;
use mon\http\Install;

/**
 * 发布Workerman应用启动入口指令
 *
 * @author Mon <985558837@qq.com>
 * @version 1.0.0
 */
class HttpBinWorkermanCommand extends Command
{
    /**
     * 指令名
     *
     * @var string
     */
    protected static $defaultName = 'http:bin_workerman';

    /**
     * 指令描述
     *
     * @var string
     */
    protected static $defaultDescription = 'Publish workerman process start file to bin directory. Use --force to overwrite existing file.';

    /**
     * 指令分组
     *
     * @var string
     */
    protected static $defaultGroup = 'mon-http';

    /**
     * 执行指令
     *
     * @param  Input  $input  输入实例
     * @param  Output $output 输出实例
     * @return mixed
     */
    public function execute(Input $input, Output $output)
    {
        // 通过 Install 驱动所在目录定位插件源码，兼容源码目录与 vendor 安装
        $source = dirname((new ReflectionClass(Install::class))->getFileName()) . DIRECTORY_SEPARATOR . 'install' . DIRECTORY_SEPARATOR . 'http.php';
        if (!is_file($source)) {
            $output->write("[error] Workerman process start file not found: {$source}");
            return;
        }

        if (!File::createDir(BIN_PATH)) {
            $output->write('[error] Create bin directory failed!');
            return;
        }

        $dest = BIN_PATH . DIRECTORY_SEPARATOR . 'http.php';
        $force = (bool) $input->getLopt('force', false);
        if (is_file($dest) && !$force) {
            $output->write("[error] {$dest} already exists, use --force to overwrite.");
            return;
        }

        if (!File::copyFile($source, $dest, $force)) {
            $output->write("[error] Publish workerman process start file failed: {$dest}");
            return;
        }

        $output->write("Publish workerman process start file success: {$dest}");
    }
}
