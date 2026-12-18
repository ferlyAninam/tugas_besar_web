<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeluarga extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 100],
            'hubungan' => ['type' => 'VARCHAR', 'constraint' => 50],
            'jenis_kelamin' => ['type' => 'VARCHAR', 'constraint' => 1],
            'alamat' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'no_hp' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('keluarga');
    }

    public function down()
    {
        $this->forge->dropTable('keluarga');
    }
}