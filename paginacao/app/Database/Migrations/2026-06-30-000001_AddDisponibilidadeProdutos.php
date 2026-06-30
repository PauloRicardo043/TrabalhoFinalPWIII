<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDisponibilidadeProdutos extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        if (!$db->fieldExists('disponivel', 'produtos')) {
            $this->forge->addColumn('produtos', [
                'disponivel' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => false,
                    'after'      => 'categoria',
                ],
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        if ($db->fieldExists('disponivel', 'produtos')) {
            $this->forge->dropColumn('produtos', 'disponivel');
        }
    }
}
