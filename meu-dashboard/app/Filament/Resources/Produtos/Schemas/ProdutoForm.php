<?php

namespace App\Filament\Resources\Produtos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ProdutoForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isOperador = $user && $user->role === 'operador_almoxarifado';

        return $schema
            ->components([
                TextInput::make('nome')
                    ->label('Nome do Produto')
                    ->placeholder('Digite o nome')
                    ->required()
                    ->disabled($isOperador),
                TextInput::make('preco')
                    ->label('Pre?o')
                    ->placeholder('R$ 0,00')
                    ->required()
                    ->numeric()
                    ->disabled($isOperador),
                TextInput::make('estoque')
                    ->label('Estoque')
                    ->placeholder('Quantidade em estoque')
                    ->required()
                    ->numeric(),
            ]);
    }
}