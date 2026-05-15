<?php

namespace App\Helpers;

use App\Models\Partner;
use App\Models\User;
use App\Models\SalesOrder;

class SalesOrderHelper
{
    /**
     * Cek apakah user bisa mengupdate status Sales Order
     */
    public static function canUpdateStatus($user, $salesOrder)
    {
        if (!$user) return false;
        
        // Admin pusat: bisa semua
        if ($user->isAdmin()) {
            return true;
        }
        
        // Partner: hanya SO milik sendiri
        if ($user->isPartner()) {
            return $salesOrder->user_create == $user->id;
        }
        
        // SBU: hanya SO milik partner yang menjadi tanggung jawabnya
        if ($user->isSbu()) {
            $partnerIds = Partner::where('sbu_koordinator_id', $user->sbu_id)->pluck('id');
            $userIds = User::whereIn('partner_id', $partnerIds)->pluck('id');
            return in_array($salesOrder->user_create, $userIds->toArray());
        }
        
        return false;
    }
    
    /**
     * Cek apakah user bisa mengelola dokumen (upload/edit/hapus)
     */
    public static function canManageDocuments($user, $salesOrder)
    {
        if (!$user) return false;
        
        // Admin pusat: bisa semua
        if ($user->isAdmin()) {
            return true;
        }
        
        // Partner: hanya SO milik sendiri
        if ($user->isPartner()) {
            return $salesOrder->user_create == $user->id;
        }
        
        // SBU: hanya SO milik partner yang menjadi tanggung jawabnya
        if ($user->isSbu()) {
            $partnerIds = Partner::where('sbu_koordinator_id', $user->sbu_id)->pluck('id');
            $userIds = User::whereIn('partner_id', $partnerIds)->pluck('id');
            return in_array($salesOrder->user_create, $userIds->toArray());
        }
        
        return false;
    }
    
    /**
     * Get filtered status list berdasarkan role
     */
  /**
 * Get filtered status list berdasarkan role
 */
public static function getFilteredStatusList($user, $statusList, $salesOrder = null)
{
    // Admin: semua status
    if ($user->isAdmin()) {
        return $statusList;
    }
    
    // SBU: hanya packing, on_shipment, completed, canceled
    if ($user->isSbu()) {
        $allowedStatusForSbu = ['packing', 'on_shipment', 'completed', 'canceled'];
        return array_intersect_key($statusList, array_flip($allowedStatusForSbu));
    }
    
    // Partner: hanya down_payment dan full_payment (jika dia pemilik)
    if ($user->isPartner() && $salesOrder && $salesOrder->user_create == $user->id) {
        $allowedStatus = ['down_payment', 'full_payment'];
        return array_intersect_key($statusList, array_flip($allowedStatus));
    }
    
    return [];
}
}