<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    use HasFactory;

    protected $table = 'fornecedor';

    protected $fillable = [
        'nome',
        'cnpj',
        'email',
        'celular',
    ];

    public function getCnpjAttribute($value)
    {
        if (empty($value)) {
            return '';
        }

        // Remove caracteres não numéricos
        $cnpj = preg_replace('/[^0-9]/', '', $value);

        // Aplica a máscara
        return vsprintf('%s%s.%s%s%s.%s%s%s/%s%s%s%s-%s%s', str_split($cnpj));
    }

    public function getCelularAttribute($value)
    {
        if (empty($value)) {
            return '';
        }

        // Remove caracteres não numéricos
        $celular = preg_replace('/[^0-9]/', '', $value);
        $length = strlen($celular);

        // Aplica a máscara (XX) XXXXX-XXXX
        if ($length == 11) {
            return '(' . substr($celular, 0, 2) . ') ' . substr($celular, 2, 5) . '-' . substr($celular, 7);
        }

        // Aplica a máscara (XX) XXXX-XXXX para telefones fixos (caso exista)
        if ($length == 10) {
            return '(' . substr($celular, 0, 2) . ') ' . substr($celular, 2, 4) . '-' . substr($celular, 6);
        }

        // Retorna o valor original se não corresponder aos formatos esperados
        return $value;
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'fornecedor_id');
    }
}
