<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUsersTable extends BaseMigration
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
        $table = $this->table('users');
        $table->addColumn('username', 'string', ['limit' => 50, 'null' => false])
              ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
              ->addColumn('role', 'string', ['limit' => 20, 'default' => 'viewer', 'null' => false])
              ->addColumn('created', 'datetime', ['default' => null, 'null' => true])
              ->addColumn('modified', 'datetime', ['default' => null, 'null' => true])
              ->addIndex(['username'], ['unique' => true])
              ->create();
    }
}
