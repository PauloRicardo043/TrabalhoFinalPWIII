<?php

namespace App\Controllers;

class ClienteController extends BaseController
{
    public function selecionarTotem()
    {
        return view('pages/cliente/totem');
    }

    public function inicio()
    {
        return view('pages/cliente/inicio');
    }

    public function produtos()
    {
        if (!$this->temTotemSelecionado()) {
            return redirect()->to(site_url('/'));
        }

        return view('pages/cliente/produtos');
    }

    public function carrinho()
    {
        if (!$this->temTotemSelecionado()) {
            return redirect()->to(site_url('/'));
        }

        return view('pages/cliente/carrinho');
    }

    public function nota($idPedido)
    {
        if (!$this->temTotemSelecionado()) {
            return redirect()->to(site_url('/'));
        }

        $dados = [
            'idPedido' => $idPedido
        ];

        return view('pages/cliente/nota', $dados);
    }

    public function acompanhar($idPedido)
    {
        if (!$this->temTotemSelecionado()) {
            return redirect()->to(site_url('/'));
        }

        return view('pages/cliente/acompanhar', [
            'idPedido' => $idPedido
        ]);
    }

    private function temTotemSelecionado(): bool
    {
        $numeroTotem = $this->request->getCookie('numero_totem')
            ?: $this->request->getGet('totem')
            ?: session()->get('numero_totem');

        return !empty($numeroTotem);
    }
}
