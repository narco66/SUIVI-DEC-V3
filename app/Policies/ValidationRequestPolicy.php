<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ValidationRequest;

class ValidationRequestPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('validation.manage') || $user->can('validation.approve');
    }

    public function view(User $user, ValidationRequest $validationRequest): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can('validation.manage');
    }

    public function update(User $user, ValidationRequest $validationRequest): bool
    {
        return $user->can('validation.manage') && $validationRequest->status === 'draft';
    }

    public function delete(User $user, ValidationRequest $validationRequest): bool
    {
        return $user->can('validation.manage') && $validationRequest->status === 'draft';
    }

    public function submit(User $user, ValidationRequest $validationRequest): bool
    {
        return $user->can('validation.manage') && $validationRequest->status === 'draft';
    }

    public function approve(User $user, ValidationRequest $validationRequest): bool
    {
        if (! $user->can('validation.approve') || $validationRequest->status !== 'submitted') {
            return false;
        }

        $step = $validationRequest->currentStep();
        if (! $step) {
            return false;
        }

        return $step->role_name === null || $user->hasRole($step->role_name);
    }

    public function reject(User $user, ValidationRequest $validationRequest): bool
    {
        return $this->approve($user, $validationRequest);
    }
}
