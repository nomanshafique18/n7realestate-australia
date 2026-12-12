<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = Contact::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function show(Request $request, Contact $user): JsonResponse|View
    {
        if (! $user->is_read) {
            $user->update(['is_read' => true]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'user' => $user->fresh(),
            ]);
        }

        $users = Contact::latest()->get();

        return view('admin.users.index', [
            'users' => $users,
            'selectedUser' => $user,
        ]);
    }

    public function markRead(Contact $user): JsonResponse
    {
        $user->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'is_read' => true,
        ]);
    }

    public function reply(Request $request, Contact $user): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'reply_message' => ['required', 'string', 'min:2'],
        ]);

        Mail::to($user->email)->send(new ContactReplyMail($user, $validated['reply_message']));

        $user->update([
            'is_read' => true,
            'replied_at' => now(),
            'reply_message' => $validated['reply_message'],
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Reply email sent successfully.',
                'user' => $user->fresh(),
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Reply email sent successfully.');
    }

    public function destroy(Request $request, Contact $user): JsonResponse|RedirectResponse
    {
        $user->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Record deleted successfully.',
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Record deleted successfully.');
    }
}

