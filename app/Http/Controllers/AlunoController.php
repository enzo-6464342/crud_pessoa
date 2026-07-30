<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    // Função para listar todos os alunos cadastrados
    public function index()
    {
        // Busca todos os registros da tabela alunos
        $alunos = Aluno::all();

        // Retorna os dados em formato JSON (padrão para APIs)
        return response()->json($alunos);
    }

    // Função para cadastrar um novo aluno
    public function store(Request $request)
    {
        // Valida os dados recebidos na requisição
        $request->validate([
            'nome'  => 'required|string|max:255',
            'email' => 'required|email|unique:alunos,email',
            'curso' => 'required|string|max:255',
        ]);

        // Cria um novo aluno no banco de dados usando os dados validados
        $aluno = Aluno::create([
            'nome'  => $request->nome,
            'email' => $request->email,
            'curso' => $request->curso,
        ]);

        // Retorna o aluno criado com status 201 (Created)
        return response()->json($aluno, 201);
    }

    // Função para excluir um aluno pelo ID
    public function destroy($id)
    {
        // Busca o aluno pelo ID, ou retorna erro 404 se não encontrar
        $aluno = Aluno::findOrFail($id);

        // Remove o registro do banco de dados
        $aluno->delete();

        // Retorna uma mensagem de confirmação
        return response()->json(['mensagem' => 'Aluno excluído com sucesso!']);
    }
}