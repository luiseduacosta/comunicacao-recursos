<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Ssindicais Model
 *
 * @method \App\Model\Entity\Ssindicai newEmptyEntity()
 * @method \App\Model\Entity\Ssindicai newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Ssindicai> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Ssindicai get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Ssindicai findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Ssindicai patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Ssindicai> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Ssindicai|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Ssindicai saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Ssindicai>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ssindicai>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Ssindicai>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ssindicai> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Ssindicai>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ssindicai>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Ssindicai>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ssindicai> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SsindicaisTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ssindicais');
        $this->setDisplayField('Secao_sindical');
        $this->setPrimaryKey('Id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Historicos', [
            'foreignKey' => 'ssindical_id',
            'className' => 'Historicos',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('Secao_sindical')
            ->maxLength('Secao_sindical', 40)
            ->requirePresence('Secao_sindical', 'create')
            ->notEmptyString('Secao_sindical');

        $validator
            ->scalar('Secao_sindical_extenso')
            ->maxLength('Secao_sindical_extenso', 114)
            ->allowEmptyString('Secao_sindical_extenso');

        $validator
            ->scalar('Estado')
            ->maxLength('Estado', 6)
            ->allowEmptyString('Estado');

        $validator
            ->scalar('Regional')
            ->maxLength('Regional', 17)
            ->allowEmptyString('Regional');

        $validator
            ->scalar('Setor')
            ->maxLength('Setor', 6)
            ->allowEmptyString('Setor');

        $validator
            ->scalar('Site')
            ->maxLength('Site', 41)
            ->allowEmptyString('Site');

        $validator
            ->scalar('Pulsefeed')
            ->maxLength('Pulsefeed', 9)
            ->allowEmptyString('Pulsefeed');

        $validator
            ->scalar('Facebook')
            ->maxLength('Facebook', 127)
            ->allowEmptyString('Facebook');

        $validator
            ->scalar('Youtube')
            ->maxLength('Youtube', 65)
            ->allowEmptyString('Youtube');

        $validator
            ->scalar('Observacoes')
            ->maxLength('Observacoes', 256)
            ->allowEmptyString('Observacoes');

        $validator
            ->boolean('ativo')
            ->notEmptyString('ativo');

        return $validator;
    }
}
