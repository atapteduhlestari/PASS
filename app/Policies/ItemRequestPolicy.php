<?php
// app/Policies/ItemRequestPolicy.php

namespace App\Policies;

use App\Models\ItemRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ItemRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin_pusat', 'sbu_koordinator', 'partner', 'partnership']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ItemRequest $itemRequest): bool
    {
        if ($user->isAdmin()) return true;

        if ($user->isSbu()) {
            return $itemRequest->sbu_koordinator_id == $user->sbu_id;
        }

        if ($user->isPartner()) {
            return $itemRequest->user_create == $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        Log::info('ItemRequestPolicy@create check', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role,
            'is_admin' => $user->isAdmin(),
            'is_partner' => $user->isPartner(),
            'is_sbu' => $user->isSbu(),
            'allowed_roles' => ['admin_pusat', 'partner', 'sbu_koordinator'],
            'result' => in_array($user->role, ['admin_pusat', 'partner', 'sbu_koordinator'])
        ]);

        // PERBAIKAN: Tambahkan sbu_koordinator
        return in_array($user->role, ['admin_pusat', 'partner', 'sbu_koordinator']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ItemRequest $itemRequest): bool
    {
        // Tidak bisa update jika sudah terkirim
        if ($itemRequest->status === ItemRequest::STATUS_TERKIRIM) {
            return false;
        }

        if ($user->isAdmin()) return true;

        if ($user->isPartner()) {
            return $itemRequest->user_create == $user->id;
        }

        if ($user->isSbu()) {
            // SBU bisa update jika item request milik partner temporary di bawahnya
            return $itemRequest->sbu_koordinator_id == $user->sbu_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ItemRequest $itemRequest): bool
    {
        // Tidak bisa hapus jika sudah terkirim
        if ($itemRequest->status === ItemRequest::STATUS_TERKIRIM) {
            return false;
        }

        // Admin atau SBU dengan partner temporary bisa hapus
        if ($user->isAdmin()) return true;
        
        if ($user->isSbu()) {
            return $itemRequest->sbu_koordinator_id == $user->sbu_id;
        }

        return false;
    }

    /**
     * Determine whether the user can update status.
     */
    public function updateStatus(User $user, ItemRequest $itemRequest): bool
    {
        if ($user->isAdmin()) return true;

        if ($user->isPartner()) {
            return $itemRequest->user_create == $user->id;
        }

        if ($user->isSbu()) {
            return $itemRequest->sbu_koordinator_id == $user->sbu_id;
        }

        return false;
    }

    /**
     * Determine whether the user can print the model.
     */
    public function print(User $user, ItemRequest $itemRequest): bool
    {
        return $this->view($user, $itemRequest);
    }
}