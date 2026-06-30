<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class PerfilController extends BaseController
{
    protected UsuarioModel $model;

    public function __construct()
    {
        $this->model = new UsuarioModel();
    }

    public function index()
    {
        $this->verificarLogin();

        $usuarioSessao = session()->get('usuario');

        $usuario = $this->model->find($usuarioSessao['id']);

        if (!$usuario) {
            return redirect()
                ->to(site_url('logout'));
        }

        return view('pages/perfil/index', [
            'usuario' => $usuario
        ]);
    }

    public function salvar()
    {
        $this->verificarLogin();

        $usuarioSessao = session()->get('usuario');
        $idUsuario = $usuarioSessao['id'];

        $usuarioAtual = $this->model->find($idUsuario);

        if (!$usuarioAtual) {
            return redirect()
                ->to(site_url('logout'));
        }

        $nome = trim((string) $this->request->getPost('nome'));
        $email = trim((string) $this->request->getPost('email'));
        $senha = (string) $this->request->getPost('senha');

        $erros = [];

        if (!$nome) {
            $erros[] = 'Informe seu nome.';
        }

        if (!$email) {
            $erros[] = 'Informe seu email.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um email válido.';
        }

        if ($senha && strlen($senha) < 6) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        }

        $usuarioComMesmoEmail = $this->model
            ->where('email', $email)
            ->first();

        if ($usuarioComMesmoEmail && (int) $usuarioComMesmoEmail['id'] !== (int) $idUsuario) {
            $erros[] = 'Este email já está sendo usado por outro usuário.';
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

            if (!empty($usuarioAtual['foto'])) {
                $fotoAntiga = $pastaUpload . $usuarioAtual['foto'];

                if (file_exists($fotoAntiga)) {
                    unlink($fotoAntiga);
                }
            }
        }

        $this->model->update($idUsuario, $dados);

        $usuarioAtualizado = $this->model->find($idUsuario);

        session()->set('usuario', $usuarioAtualizado);

        return redirect()
            ->to(site_url('perfil'))
            ->with('success', 'Perfil atualizado com sucesso.');
    }
}