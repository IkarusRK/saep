<?php

namespace App\Filament\Resources\Produtos\Pages;


use App\Filament\Resources\Produtos\ProdutoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListProdutos extends ListRecords
{
    protected static string $resource = ProdutoResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];

        // Apenas admin pode criar produtos
        if (Auth::user() && Auth::user()->role === 'admin') {
            $actions[] = CreateAction::make();
        }

        return $actions;
    }
}
