<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class UsuarioAdminController extends BaseController
{
    protected UsuarioModel $model;

    public function __construct()
    {
        $this->model = new UsuarioModel();
    }

    private function verificarAdmin()
    {
        $this->verificarLogin();

        $usuario = session()->get('usuario');

        if (($usuario['tipo'] ?? '') !== 'admin') {
            redirect()->to(site_url('erro/401'))->send();
            exit;
        }
    }

    public function index()
    {
        $this->verificarAdmin();

        $busca = $this->request->getGet('busca');
        $tipo = $this->request->getGet('tipo');
        $status = $this->request->getGet('status');
        $porPagina = $this->request->getGet('por_pagina') ?? 10;

        if ($busca) {
            $this->model
                ->groupStart()
                    ->like('nome', $busca)
                    ->orLike('email', $busca)
                ->groupEnd();
        }

        if ($tipo) {
            $this->model->where('tipo', $tipo);
        }

        if ($status !== null && $status !== '') {
            $this->model->where('bloqueado', $status);
        }

        $usuarios = $this->model
            ->orderBy('id', 'DESC')
            ->paginate((int) $porPagina);

        return view('pages/usuarios/index', [
            'usuarios' => $usuarios,
            'pager' => $this->model->pager,
            'busca' => $busca,
            'tipo' => $tipo,
            'status' => $status,
            'porPagina' => $porPagina,
        ]);
    }

    public function novo()
    {
        $this->verificarAdmin();

        return view('pages/usuarios/form', [
            'usuarioEditado' => null
        ]);
    }

    public function editar($id)
    {
        $this->verificarAdmin();

        $usuario = $this->model->find($id);

        if (!$usuario) {
            return redirect()
                ->to(site_url('admin/usuarios'))
                ->with('error', 'Usuário não encontrado.');
        }

        return view('pages/usuarios/form', [
            'usuarioEditado' => $usuario
        ]);
    }

    public function salvar()
    {
        $this->verificarAdmin();

        $id = $this->request->getPost('id');
        $isUpdate = !empty($id);

        $nome = trim((string) $this->request->getPost('nome'));
        $email = trim((string) $this->request->getPost('email'));
        $senha = (string) $this->request->getPost('senha');
        $tipo = $this->request->getPost('tipo');
        $bloqueado = $this->request->getPost('bloqueado') ? 1 : 0;

        $erros = [];

        if (!$nome) {
            $erros[] = 'Informe o nome do usuário.';
        }

        if (!$email) {
            $erros[] = 'Informe o email do usuário.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um email válido.';
        }

        if (!in_array($tipo, ['admin', 'user'])) {
            $erros[] = 'Tipo de usuário inválido.';
        }

        if (!$isUpdate && strlen($senha) < 6) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        }

        if ($isUpdate && $senha && strlen($senha) < 6) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        }

        $usuarioComMesmoEmail = $this->model
            ->where('email', $email)
            ->first();

        if ($usuarioComMesmoEmail) {
            if (!$isUpdate || (int) $usuarioComMesmoEmail['id'] !== (int) $id) {
                $erros[] = 'Este email já está cadastrado.';
            }
        }

        $foto = $this->request->getFile('foto');

        if ($foto && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            $regrasFoto = [
                'foto' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/gif]|max_size[foto,2048]'
            ];

            if (!$this->validate($regrasFoto)) {
                $erros = array_merge($erros, $this->validator->getErrors());
            }
        }

        if (!empty($erros)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $erros);
        }

        $dados = [
            'nome' => $nome,
            'email' => $email,
            'tipo' => $tipo,
            'bloqueado' => $bloqueado,
        ];

        if ($senha) {
            $dados['senha_hash'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $pastaUpload = FCPATH . 'uploads/usuarios/';

            if (!is_dir($pastaUpload)) {
                mkdir($pastaUpload, 0777, true);
            }

            $nomeFoto = $foto->getRandomName();
            $foto->move($pastaUpload, $nomeFoto);

            $dados['foto'] = $nomeFoto;

            if ($isUpdate) {
                $usuarioAntigo = $this->model->find($id);

                if ($usuarioAntigo && !empty($usuarioAntigo['foto'])) {
                    $fotoAntiga = $pastaUpload . $usuarioAntigo['foto'];

                    if (file_exists($fotoAntiga)) {
                        unlink($fotoAntiga);
                    }
                }
            }
        }

        if ($isUpdate) {
            $this->model->update($id, $dados);

            $usuarioSessao = session()->get('usuario');

            if ((int) ($usuarioSessao['id'] ?? 0) === (int) $id) {
                $usuarioAtualizado = $this->model->find($id);
                session()->set('usuario', $usuarioAtualizado);
            }

            return redirect()
                ->to(site_url('admin/usuarios'))
                ->with('success', 'Usuário atualizado com sucesso.');
        }

        $this->model->insert($dados);

        return redirect()
            ->to(site_url('admin/usuarios'))
            ->with('success', 'Usuário cadastrado com sucesso.');
    }

    public function bloquear($id)
    {
        $this->verificarAdmin();

        $usuarioLogado = session()->get('usuario');

        if ((int) ($usuarioLogado['id'] ?? 0) === (int) $id) {
            return redirect()
                ->to(site_url('admin/usuarios'))
                ->with('error', 'Você não pode bloquear o próprio usuário.');
        }

        $usuario = $this->model->find($id);

        if (!$usuario) {
            return redirect()
                ->to(site_url('admin/usuarios'))
                ->with('error', 'Usuário não encontrado.');
        }

        $this->model->update($id, [
            'bloqueado' => 1
        ]);

        return redirect()
            ->to(site_url('admin/usuarios'))
            ->with('success', 'Usuário bloqueado com sucesso.');
    }

    public function desbloquear($id)
    {
        $this->verificarAdmin();

        $usuario = $this->model->find($id);

        if (!$usuario) {
            return redirect()
                ->to(site_url('admin/usuarios'))
                ->with('error', 'Usuário não encontrado.');
        }

        $this->model->update($id, [
            'bloqueado' => 0
        ]);

        return redirect()
            ->to(site_url('admin/usuarios'))
            ->with('success', 'Usuário desbloqueado com sucesso.');
    }
}