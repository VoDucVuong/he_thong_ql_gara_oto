<?php

namespace App\Policies;

use App\Models\AiConsultation;
use App\Models\User;

class AiConsultationPolicy
{
    public function view(User $user, AiConsultation $consultation): bool
    {
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        return $user->isCustomer()
            && $user->customer !== null
            && $consultation->customer_id === $user->customer->id;
    }

    public function feedback(User $user, AiConsultation $consultation): bool
    {
        return $user->isCustomer()
            && $user->customer !== null
            && $consultation->customer_id === $user->customer->id;
    }
}
