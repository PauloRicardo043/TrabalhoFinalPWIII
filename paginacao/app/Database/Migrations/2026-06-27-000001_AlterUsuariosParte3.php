<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsuariosParte3 extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        if (!$db->fieldExists('nome', 'usuarios')) {
            $this->forge->addColumn('usuarios', [
                'nome' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'id',
                ],
            ]);
        }

        if (!$db->fieldExists('foto', 'usuarios')) {
            $this->forge->addColumn('usuarios', [
                'foto' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'email',
                ],
            ]);
        }

        if (!$db->fieldExists('bloqueado', 'usuarios')) {
            $this->forge->addColumn('usuarios', [
                'bloqueado' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'after'      => 'tipo',
                ],
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        if ($db->fieldExists('bloqueado', 'usuarios')) {
            $this->forge->dropColumn('usuarios', 'bloqueado');
        }

        if ($db->fieldExists('foto', 'usuarios')) {
            $this->forge->dropColumn('usuarios', 'foto');
        }

        if ($db->fieldExists('nome', 'usuarios')) {
            $this->forge->dropColumn('usuarios', 'nome');
        }
    }
}