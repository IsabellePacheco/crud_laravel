<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ferramenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FerramentasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:usuarios');
    }

    public function index(Request $request)
    {
        $ferramentas = ferramenta::orderBy('nome')->paginate(15);
        $debug = (bool) $request->query('debug');

        // Log para debug
        if ($debug) {
            Log::info('Debug ferramentas', [
                'post' => $request->all(),
                'session' => session()->all()
            ]);
        }

        return view('ferramentas.index', compact('ferramentas', 'debug'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'tamanho' => 'required|in:Pequena,Media,Grande',
            'categoria' => 'required|string|max:50',
            'estoque_minimo' => 'required|integer|min:0',
            'ativo' => 'nullable|boolean',
        ]);

        // Normalizar preço (vírgula para ponto)
        $data['preco'] = str_replace(',', '.', $data['preco']);
        $data['ativo'] = (bool)($data['ativo'] ?? true);

        try {
            ferramenta::create($data);

            Log::info('Ferramenta cadastrada', ['ferramenta' => $data['nome']]);

            return redirect()->route('ferramentas.index')
                ->with('success', 'Ferramenta cadastrada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao cadastrar ferramenta', ['erro' => $e->getMessage()]);

            return redirect()->route('ferramentas.index')
                ->with('error', 'Erro ao cadastrar ferramenta: ' . $e->getMessage());
        }
    }

    public function edit(Ferramenta $ferramenta)
    {
        return view('ferramentas.edit', compact('ferramenta'));
    }

    public function update(Request $request, Ferramenta $ferramenta)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:100',
            'Descrição' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'tamanho' => 'required|in:Pequena,Media,Grande',
            'categoria' => 'required|string|max:50',
            'estoque_minimo' => 'required|integer|min:0',
            'ativo' => 'nullable|boolean',
        ]);

        // Normalizar preço (vírgula para ponto)
        $data['preco'] = str_replace(',', '.', $data['preco']);
        $data['ativo'] = (bool)($data['ativo'] ?? true);

        try {
            $ferramenta->update($data);

            Log::info('Ferramenta atualizada', ['ferramenta' => $ferramenta->nome]);

            return redirect()->route('ferramentas.index')
                ->with('success', 'Ferramenta atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar ferramenta', ['erro' => $e->getMessage()]);

            return redirect()->route('ferramentas.index')
                ->with('error', 'Erro ao atualizar ferramenta: ' . $e->getMessage());
        }
    }

    public function destroy(Ferramenta $ferramenta)
    {
        try {
            $nome = $ferramenta->nome;
            $ferramenta->delete();

            Log::info('Ferramenta excluída', ['ferramenta' => $nome]);

            return redirect()->route('ferramentas.index')
                ->with('success', 'Ferramenta excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir ferramenta', ['erro' => $e->getMessage()]);

            return redirect()->route('ferramentas.index')
                ->with('error', 'Erro ao excluir ferramenta: ' . $e->getMessage());
        }
    }
}
