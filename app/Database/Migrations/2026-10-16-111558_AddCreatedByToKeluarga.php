<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCreatedByToKeluarga extends Migration
{
    public function up()
    {
        $this->forge->addColumn('keluarga', [
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'no_hp',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('keluarga', 'created_by');
    }
}