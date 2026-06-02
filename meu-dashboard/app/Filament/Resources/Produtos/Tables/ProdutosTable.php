<?php

namespace App\Filament\Resources\Produtos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProdutosTable
{
    public static function configure(Table $table): Table
    {
        $isAdmin = Auth::user() && Auth::user()->role === 'admin';

        return $table
            ->columns([
                TextColumn::make('nome')
                    ->label('Produto')
                    ->searchable(),
                TextColumn::make('preco')
                    ->label('Pre?o')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('estoque')
                    ->label('Estoque')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions(array_filter([
                $isAdmin ? BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]) : null,
            ]));
    }
}