<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Patents Model
 *
 * @method \App\Model\Entity\Patent newEmptyEntity()
 * @method \App\Model\Entity\Patent newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Patent> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Patent get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Patent findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Patent patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Patent> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Patent|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Patent saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Patent>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Patent>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Patent>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Patent> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Patent>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Patent>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Patent>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Patent> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PatentsTable extends Table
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

        $this->setTable('patents');
        $this->setDisplayField('title');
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
            ->scalar('id')
            ->allowEmptyString('id');

        $validator
            ->scalar('title')
            ->allowEmptyString('title');

        $validator
            ->scalar('assignee')
            ->allowEmptyString('assignee');

        $validator
            ->scalar('inventor_author')
            ->allowEmptyString('inventor_author');

        $validator
            ->dateTime('priority_date')
            ->allowEmptyDateTime('priority_date');

        $validator
            ->dateTime('filing_date')
            ->allowEmptyDateTime('filing_date');

        $validator
            ->dateTime('publication_date')
            ->allowEmptyDateTime('publication_date');

        $validator
            ->dateTime('grant_date')
            ->allowEmptyDateTime('grant_date');

        $validator
            ->scalar('result_link')
            ->allowEmptyString('result_link');

        $validator
            ->scalar('figure_link')
            ->allowEmptyString('figure_link');

        return $validator;
    }
}
