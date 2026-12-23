<?php

namespace App\Domain\ParentPortal\Policies;

use App\Domain\Identity\Enums\RoleEnum;
use App\Domain\Identity\Models\User;
use App\Domain\ParentPortal\Models\ParentStudentLink;
use Illuminate\Auth\Access\HandlesAuthorization;

class ParentStudentLinkPolicy
{
    use HandlesAuthorization;

    public function view(User $user, ParentStudentLink $link): bool
    {
        // Admins can view any link
        if ($user->hasRole([RoleEnum::SUPER_ADMIN, RoleEnum::SCHOOL_ADMIN])) {
            return true;
        }

        // Parent can view only their own link
        return $user->id === $link->parent_user_id;
    }

    public function viewStudentData(User $user, User $student): bool
    {
        // Admins and teachers have standard role access
        if ($user->hasRole([RoleEnum::SUPER_ADMIN, RoleEnum::SCHOOL_ADMIN, RoleEnum::TEACHER])) {
            return true;
        }

        // Parent must have an approved, non-revoked link to the student
        return ParentStudentLink::where('parent_user_id', $user->id)
            ->where('student_user_id', $student->id)
            ->where('verification_status', 'approved')
            ->whereNull('revoked_at')
            ->exists();
    }

    public function manage(User $user): bool
    {
        return $user->hasRole([RoleEnum::SUPER_ADMIN, RoleEnum::SCHOOL_ADMIN])
            || $user->hasPermission('parent_link.approve');
    }
}

