<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Ssindicai Entity
 *
 * @property int $Id
 * @property string $Secao_sindical
 * @property string|null $Secao_sindical_extenso
 * @property string|null $Estado
 * @property string|null $Regional
 * @property string|null $Setor
 * @property string|null $Site
 * @property string|null $Pulsefeed
 * @property string|null $Facebook
 * @property string|null $Youtube
 * @property string|null $Observacoes
 * @property bool $ativo
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class Ssindicai extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'Secao_sindical' => true,
        'Secao_sindical_extenso' => true,
        'Estado' => true,
        'Regional' => true,
        'Setor' => true,
        'Site' => true,
        'Pulsefeed' => true,
        'Facebook' => true,
        'Youtube' => true,
        'Observacoes' => true,
        'ativo' => true,
        'created' => true,
        'modified' => true,
    ];
}
