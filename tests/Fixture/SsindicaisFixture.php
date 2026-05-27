<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SsindicaisFixture
 */
class SsindicaisFixture extends TestFixture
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
                'Id' => 1,
                'Secao_sindical' => 'Lorem ipsum dolor sit amet',
                'Secao_sindical_extenso' => 'Lorem ipsum dolor sit amet',
                'Estado' => 'Lore',
                'Regional' => 'Lorem ipsum dol',
                'Setor' => 'Lore',
                'Site' => 'Lorem ipsum dolor sit amet',
                'Pulsefeed' => 'Lorem i',
                'Facebook' => 'Lorem ipsum dolor sit amet',
                'Youtube' => 'Lorem ipsum dolor sit amet',
                'Observacoes' => 'Lorem ipsum dolor sit amet',
                'ativo' => 1,
                'created' => '2026-05-26 16:48:55',
                'modified' => '2026-05-26 16:48:55',
            ],
        ];
        parent::init();
    }
}
