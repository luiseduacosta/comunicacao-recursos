<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HistoricosFixture
 */
class HistoricosFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'ssindical_id' => 1,
                'ano' => 'Lo',
                'evento' => 'Lorem ipsum dolor sit amet',
                'quantidade' => 1,
                'observacoes' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-05-26 16:48:56',
                'modified' => '2026-05-26 16:48:56',
            ],
        ];
        parent::init();
    }
}
