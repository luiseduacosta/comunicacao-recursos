<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateHistoricosTable extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('historicos');
        $table->addColumn('ssindical_id', 'integer', ['null' => false])
              ->addColumn('ano', 'string', ['limit' => 4, 'null' => false])
              ->addColumn('evento', 'string', ['limit' => 30, 'null' => false])
              ->addColumn('quantidade', 'integer', ['limit' => 6, 'null' => false])
              ->addColumn('observacoes', 'string', ['limit' => 256, 'null' => true])
              ->addColumn('created', 'datetime', ['default' => null, 'null' => true])
              ->addColumn('modified', 'datetime', ['default' => null, 'null' => true])
              ->addForeignKey('ssindical_id', 'ssindicais', 'Id', [
                  'delete' => 'CASCADE',
                  'update' => 'CASCADE'
              ])
              ->create();
    }
}
