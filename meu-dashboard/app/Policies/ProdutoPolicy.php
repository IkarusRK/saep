<?php

namespace App\Policies;

use App\Models\Produto;
use App\Models\User;

class ProdutoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'operador_almoxarifado']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Produto $produto): bool
    {
        return in_array($user->role, ['admin', 'operador_almoxarifado']);
    }

    /**
     * Determine whether the user can create models.
     * Operador de almoxarifado NÃO pode criar produtos
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     * Operador de almoxarifado pode APENAS editar estoque
     */
    public function update(User $user, Produto $produto): bool
    {
        return in_array($user->role, ['admin', 'operador_almoxarifado']);
    }

    /**
     * Determine whether the user can delete the model.
     * Operador de almoxarifado NÃO pode deletar produtos
     */
    public function delete(User $user, Produto $produto): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Produto $produto): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Produto $produto): bool
    {
        return $user->role === 'admin';
    }
}
