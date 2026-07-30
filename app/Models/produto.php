<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    // Define quais campos podem ser preenchidos em massa (mass assignment)
    // Isso é necessário para usar Produto::create([...]) no Controller
    protected $fillable = [
        'nome',
        'preco',
        'quantidade',
    ];
}