<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PatentsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PatentsTable Test Case
 */
class PatentsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PatentsTable
     */
    protected $Patents;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Patents',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Patents') ? [] : ['className' => PatentsTable::class];
        $this->Patents = $this->getTableLocator()->get('Patents', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Patents);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PatentsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
