<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Historicos Model
 *
 * @property \App\Model\Table\SsindicaisTable&\Cake\ORM\Association\BelongsTo $Ssindicals
 *
 * @method \App\Model\Entity\Historico newEmptyEntity()
 * @method \App\Model\Entity\Historico newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Historico> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Historico get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Historico findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Historico patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Historico> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Historico|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Historico saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Historico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Historico>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Historico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Historico> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Historico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Historico>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Historico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Historico> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HistoricosTable extends Table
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

        $this->setTable('historicos');
        $this->setDisplayField('ano');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Ssindicals', [
            'foreignKey' => 'ssindical_id',
            'className' => 'Ssindicais',
            'joinType' => 'INNER',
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
            ->integer('ssindical_id')
            ->notEmptyString('ssindical_id');

        $validator
            ->scalar('ano')
            ->maxLength('ano', 4)
            ->requirePresence('ano', 'create')
            ->notEmptyString('ano');

        $validator
            ->scalar('evento')
            ->maxLength('evento', 30)
            ->requirePresence('evento', 'create')
            ->notEmptyString('evento');

        $validator
            ->integer('quantidade')
            ->requirePresence('quantidade', 'create')
            ->notEmptyString('quantidade');

        $validator
            ->scalar('observacoes')
            ->maxLength('observacoes', 256)
            ->allowEmptyString('observacoes');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['ssindical_id'], 'Ssindicals'), ['errorField' => 'ssindical_id']);

        return $rules;
    }
}
