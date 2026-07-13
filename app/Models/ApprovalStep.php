<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalStep extends Model
{
    protected $fillable = [
        'requisition_id', 'step_order', 'step_type', 'label', 'description',
        'required', 'approver_id', 'status', 'comment', 'acted_at',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
        'required' => 'boolean',
    ];

    public function requisition()
    {
        return $this->belongsTo(Requisition::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    /**
     * Only the assigned approver can act, and only when this is the
     * next pending step in the sequence for the requisition.
     */
    public function canBeActedOnBy(User $user): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        if ($this->approver_id !== $user->id) {
            return false;
        }

        $current = $this->requisition->currentStep();

        return $current && $current->id === $this->id;
    }
}
