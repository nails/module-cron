<?php

namespace Tests\Cron\Console\Command;

use Nails\Cron\Console\Command\Run;
use Nails\Cron\Cron\Task\AbstractFixture;
use Nails\Cron\Cron\Task\ConcreteFixture;
use Nails\Cron\Interfaces\Task;
use Nails\Testing;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Output\NullOutput;

class DiscoverTasksTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        if (!defined('NAILS_APP_PATH')) {
            $_ENV['PRIVATE_KEY']    = $_ENV['PRIVATE_KEY'] ?? 'abc123';
            $_SERVER['PRIVATE_KEY'] = $_SERVER['PRIVATE_KEY'] ?? 'abc123';
            putenv('PRIVATE_KEY=' . $_ENV['PRIVATE_KEY']);
            Testing::bootstrapModule(dirname(__DIR__, 2) . '/bootstrap.php');
        }
    }

    public function test_discovery_skips_non_instantiable_task_classes(): void
    {
        $aTasks = [];

        Run::discoverTasks(new NullOutput(), $aTasks);

        $aClasses = array_map('get_class', $aTasks);

        self::assertContains(ConcreteFixture::class, $aClasses);
        self::assertNotContains(AbstractFixture::class, $aClasses);

        foreach ($aTasks as $oTask) {
            self::assertInstanceOf(Task::class, $oTask);
            self::assertTrue((new \ReflectionClass($oTask))->isInstantiable());
        }
    }
}
