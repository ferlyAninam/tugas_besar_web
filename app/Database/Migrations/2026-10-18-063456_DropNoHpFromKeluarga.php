<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropNoHpFromKeluarga extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('keluarga', 'no_hp');
    }

    public function down()
    {
        $this->forge->addColumn('keluarga', [
            'no_hp' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ]);
    }
}