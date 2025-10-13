<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ferramenta extends Model
{
    use HasFactory;

    // Desabilita o gerenciamento automático de timestamps (created_at, updated_at)
    public $timestamps = false; 

    // Campos que podem ser preenchidos de forma massiva
    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'tamanho',
        'categoria',
        'estoque_minimo',
        'ativo',
    ];

    // Definindo o tipo dos campos, para conversão automática
    protected $casts = [
        'preco' => 'decimal:2',  // Definindo como decimal com 2 casas decimais
        'ativo' => 'boolean',    // Definindo como booleano
        'estoque_minimo' => 'integer', // Definindo como inteiro
    ];

    // Relacionamento: uma ferramenta pode ter muitas movimentações (entradas e saídas)
    public function movimentacoes(): HasMany
    {
        return $this->hasMany(Movimentacao::class);
    }

    // Calcula o estoque atual (entradas - saídas)
    public function getEstoqueAtualAttribute(): int
    {
        // Calcula as entradas e saídas
        $entradas = $this->movimentacoes()->where('tipo', 'entrada')->sum('quantidade');
        $saidas = $this->movimentacoes()->where('tipo', 'saida')->sum('quantidade');
        return (int) $entradas - (int) $saidas;  // Retorna o estoque atual
    }

    // Verifica se o estoque está abaixo do mínimo
    public function getEstoqueBaixoAttribute(): bool
    {
        return $this->estoque_atual <= $this->estoque_minimo; // Compara com o estoque mínimo
    }

    // Scope para ferramentas ativas
    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);  // Apenas ferramentas que estão ativas
    }

    // Atributos que não podem ser nulos
    public static function rules()
    {
        return [
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string|max:500',  // Certifique-se de que a descrição tem um limite de tamanho
            'preco' => 'required|numeric',
            'tamanho' => 'nullable|string|max:100',
            'categoria' => 'nullable|string|max:100',
            'estoque_minimo' => 'required|integer',
            'ativo' => 'required|boolean',
        ];
    }
}
