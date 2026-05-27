<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateSsindicaisTable extends BaseMigration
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
        $table = $this->table('ssindicais', ['id' => 'Id', 'primary_key' => 'Id']);
        $table->addColumn('Secao_sindical', 'string', ['limit' => 40, 'null' => false])
              ->addColumn('Secao_sindical_extenso', 'string', ['limit' => 114, 'null' => true])
              ->addColumn('Estado', 'string', ['limit' => 6, 'null' => true])
              ->addColumn('Regional', 'string', ['limit' => 17, 'null' => true])
              ->addColumn('Setor', 'string', ['limit' => 6, 'null' => true])
              ->addColumn('Site', 'string', ['limit' => 41, 'null' => true])
              ->addColumn('Pulsefeed', 'string', ['limit' => 9, 'null' => true])
              ->addColumn('Facebook', 'string', ['limit' => 127, 'null' => true])
              ->addColumn('Youtube', 'string', ['limit' => 65, 'null' => true])
              ->addColumn('Observacoes', 'string', ['limit' => 256, 'null' => true])
              ->addColumn('ativo', 'boolean', ['default' => true, 'null' => false])
              ->addColumn('created', 'datetime', ['default' => null, 'null' => true])
              ->addColumn('modified', 'datetime', ['default' => null, 'null' => true])
              ->create();
    }
}
