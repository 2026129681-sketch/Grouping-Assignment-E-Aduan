<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Complaint;
use App\Models\Unit;

// Shared by every page that can open the detail / edit / manage pop-ups
// (?detail=ADU-2026-101, ?edit=..., ?manage=...)
trait HandlesComplaintModals
{
    protected function modalItems(): array
    {
        $user = auth()->user();
        $with = ['user', 'location', 'category', 'unit', 'latestResponse'];

        $find = fn (?string $ref) => $ref
            ? Complaint::with($with)->where('reference_no', $ref)->first()
            : null;

        // Detail: owner or any admin
        $detItem = $find(request('detail'));
        if ($detItem && ! $user->isAdmin() && $detItem->user_id !== $user->id) {
            $detItem = null;
        }

        // Edit: owner only, and only while Pending
        $editItem = $user->isAdmin() ? null : $find(request('edit'));
        if ($editItem && ($editItem->user_id !== $user->id || $editItem->status !== 'Pending')) {
            $editItem = null;
        }

        // Manage: head admin only
        $admItem = $user->isHeadAdmin() ? $find(request('manage')) : null;

        return [
            'detItem'  => $detItem,
            'editItem' => $editItem,
            'admItem'  => $admItem,
            'closeUrl' => request()->fullUrlWithoutQuery(['detail', 'edit', 'manage']),
            'units'    => $admItem ? Unit::orderBy('id')->get() : collect(),
        ];
    }
}
