<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SsindicaisTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SsindicaisTable Test Case
 */
class SsindicaisTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SsindicaisTable
     */
    protected $Ssindicais;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Ssindicais',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Ssindicais') ? [] : ['className' => SsindicaisTable::class];
        $this->Ssindicais = $this->getTableLocator()->get('Ssindicais', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Ssindicais);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SsindicaisTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
