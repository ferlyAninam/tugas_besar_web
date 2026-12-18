<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToKeluarga extends Migration
{
    public function up()
    {
        $this->forge->addColumn('keluarga', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'created_by',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('keluarga', 'foto');
    }
}