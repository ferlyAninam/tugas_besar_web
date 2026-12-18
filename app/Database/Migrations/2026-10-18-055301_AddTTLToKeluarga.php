<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTtlToKeluarga extends Migration
{
    public function up()
    {
        $this->forge->addColumn('keluarga', [
            'tempat_lahir' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'hubungan',
            ],
            'tanggal_lahir' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'tempat_lahir',
            ],
        ]);

        if ($this->db->fieldExists('pekerjaan', 'keluarga')) {
            $this->forge->dropColumn('keluarga', 'pekerjaan');
        }
    }

    public function down()
    {
        $this->forge->dropColumn('keluarga', ['tempat_lahir', 'tanggal_lahir']);
    }
}