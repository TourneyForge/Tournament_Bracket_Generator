<?php

namespace Tests\Database;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class MigrationsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $refresh   = false;
    protected $namespace = null;

    public function testAllMigrationsRunOnAnEmptyDatabase(): void
    {
        $runner = service('migrations');
        $runner->setNamespace(null);

        $this->assertCount(count($runner->findMigrations()), $runner->getHistory('tests'));

        foreach (['users', 'tournaments', 'brackets', 'participants', 'votes', 'groups', 'settings'] as $table) {
            $this->assertTrue($this->db->tableExists($table), "Missing table: {$table}");
        }
    }

    public function testAllMigrationsRollBackCleanly(): void
    {
        $runner = service('migrations');
        $runner->setNamespace(null);

        $this->assertTrue($runner->regress(0, 'tests'));
        $this->assertSame([], $runner->getHistory('tests'));
        $this->assertSame(['migrations'], $this->db->resetDataCache()->listTables());
    }
}
