<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * index()
     * Responsável por LISTAR todos os produtos cadastrados.
     * Chamada quando a rota GET /api/produtos é acessada.
     */
    public function index()
    {
        // Produto::all() busca todos os registros da tabela 'produtos'
        // e já retorna automaticamente em formato JSON
        $produtos = Produto::all();

        return response()->json($produtos, 200);
    }

    /**
     * store()
     * Responsável por CADASTRAR um novo produto.
     * Chamada quando a rota POST /api/produtos é acessada.
     */
    public function store(Request $request)
    {
        // Valida os dados recebidos na requisição
        // Se algum campo não passar na validação, o Laravel já
        // retorna automaticamente um erro 422 com a mensagem
        $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'quantidade' => 'required|integer|min:0',
        ]);

        // Cria o produto no banco usando os dados validados
        // (só funciona porque definimos $fillable no Model)
        $produto = Produto::create([
            'nome' => $request->nome,
            'preco' => $request->preco,
            'quantidade' => $request->quantidade,
        ]);

        // Retorna o produto criado com status 201 (Created)
        return response()->json($produto, 201);
    }

    /**
     * destroy()
     * Responsável por EXCLUIR um produto pelo ID.
     * Chamada quando a rota DELETE /api/produtos/{id} é acessada.
     */
    public function destroy($id)
    {
        // Busca o produto pelo ID; se não encontrar,
        // findOrFail já lança um erro 404 automaticamente
        $produto = Produto::findOrFail($id);

        // Remove o registro do banco de dados
        $produto->delete();

        // Retorna uma mensagem de confirmação
        return response()->json([
            'mensagem' => 'Produto excluído com sucesso.'
        ], 200);
    }
}