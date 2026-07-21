<?php

namespace App\Models;

use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[UseFactory(ClientFactory::class)]
class Client extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'clients';

    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    protected $translatable = ['name'];
}
