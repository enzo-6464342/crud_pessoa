<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    // Define quais campos podem ser preenchidos via mass assignment (create/store)
    protected $fillable = [
        'nome',
        'email',
        'curso',
    ];
}