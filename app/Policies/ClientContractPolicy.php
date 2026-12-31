<?php

namespace App\Policies;

use App\Models\ClientContract;
use App\Models\User;

class ClientContractPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && in_array($user->role, ['super_admin', 'admin', 'finance', 'ops_manager'], true);
    }

    public function manage(User $user, ClientContract $contract): bool
    {
        return $user->is_active
            && (int) $user->companyId() === (int) $contract->company_id
            && in_array($user->role, ['super_admin', 'admin', 'finance'], true);
    }
}
