<?php

namespace App\Http\Controllers;

use App\Enums\ClassMemberRole;
use App\Models\Classroom;
use App\Models\User;
use App\Services\ClassroomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClassMemberController extends Controller
{
    public function __construct(
        private readonly ClassroomService $classroomService
    ) {}

    /**
     * Invite a student or co-teacher by email.
     */
    public function invite(Request $request, Classroom $classroom): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:student,co_teacher'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User dengan email tersebut tidak ditemukan.']);
        }

        if ($user->isMemberOf($classroom->id)) {
            return back()->withErrors(['email' => 'User sudah menjadi anggota kelas ini.']);
        }

        $role = ClassMemberRole::from($validated['role']);
        $this->classroomService->addMember($classroom, $user, $role);

        return back()->with('success', "{$user->name} berhasil ditambahkan sebagai {$role->label()}.");
    }

    /**
     * Remove a member from the class.
     */
    public function remove(Request $request, Classroom $classroom, User $user): RedirectResponse
    {
        // Prevent removing the owner
        if ($classroom->isOwner($user)) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus pemilik kelas.']);
        }

        $this->classroomService->removeMember($classroom, $user);

        return back()->with('success', "{$user->name} dihapus dari kelas.");
    }

    /**
     * Toggle mute on a student.
     */
    public function toggleMute(Classroom $classroom, User $user): RedirectResponse
    {
        $isMuted = $this->classroomService->toggleMute($classroom, $user);
        $status = $isMuted ? 'dimute' : 'di-unmute';

        return back()->with('success', "{$user->name} berhasil {$status}.");
    }
}
