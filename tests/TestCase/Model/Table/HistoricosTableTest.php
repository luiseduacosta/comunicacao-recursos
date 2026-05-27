<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HistoricosTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HistoricosTable Test Case
 */
class HistoricosTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\HistoricosTable
     */
    protected $Historicos;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Historicos',
        'app.Ssindicals',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Historicos') ? [] : ['className' => HistoricosTable::class];
        $this->Historicos = $this->getTableLocator()->get('Historicos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Historicos);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\HistoricosTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\HistoricosTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
