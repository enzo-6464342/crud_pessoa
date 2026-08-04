<?php

namespace App\Http\Controllers;

use App\Models\Pessoa;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PessoaController extends Controller
{
    /*
     * FUNÇÃO LISTAR
     * Responsável por buscar todas as pessoas cadastradas.
     */
    public function index()
    {
        $pessoas = Pessoa::all();

        return response()->json($pessoas);
    }

    /*
     * FUNÇÃO CADASTRAR
     * Recebe os dados enviados pelo Vue e salva no banco.
     */
    public function store(Request $request)
    {
        $pessoa = Pessoa::create([
            'nome' => $request->nome
        ]);

        return response()->json($pessoa);
    }

    /*
     * FUNÇÃO EXCLUIR
     * Remove uma pessoa pelo ID.
     */
    public function destroy($id)
    {
        try {

            // Procura a pessoa pelo ID
            $pessoa = Pessoa::findOrFail($id);

            // Exclui a pessoa
            $pessoa->delete();

            return response()->json([
                'mensagem' => 'Pessoa excluída com sucesso!'
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'erro' => 'Pessoa não encontrada.'
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'erro' => 'Erro ao excluir a pessoa.',
                'detalhes' => $e->getMessage()
            ], 500);

        }
    }
}