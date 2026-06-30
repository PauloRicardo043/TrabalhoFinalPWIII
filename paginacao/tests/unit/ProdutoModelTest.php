<?php

use CodeIgniter\Test\CIUnitTestCase;

final class ProdutoModelTest extends CIUnitTestCase
{
    public function testDisponibilidadeFieldIsAllowed(): void
    {
        $model = new \App\Models\ProdutoModel();

        $this->assertContains('disponivel', $model->allowedFields);
    }

    public function testDisponibilidadeCanBeNumericQuantity(): void
    {
        $model = new \App\Models\ProdutoModel();

        $data = [
            'nome' => 'Café',
            'preco' => 4.50,
            'categoria' => 'Bebidas',
            'disponivel' => 12,
        ];

        $this->assertTrue($model->validate($data));
    }
}
