<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $query = ChatSession::withCount([
            'messages as unread_count' => fn ($q) => $q->where('sender_type', 'visitor')->where('is_read_by_operator', false),
        ]);

        if ($search !== '') {
            $query->where('visitor_name', 'like', '%' . $search . '%');
        }

        if ($statusFilter === 'open') {
            $query->where('status', 'open');
        } elseif ($statusFilter === 'closed') {
            $query->where('status', 'closed');
        } elseif ($statusFilter === 'unread') {
            $query->whereHas('messages', fn ($q) => $q->where('sender_type', 'visitor')->where('is_read_by_operator', false));
        }

        $sessions = $query
            ->orderByDesc('last_message_at')
            ->orderByDesc('id_chat_session')
            ->paginate(15)
            ->withQueryString();

        $totalSessions = ChatSession::count();
        $openSessionsCount = ChatSession::where('status', 'open')->count();
        $unreadSessionsCount = ChatSession::whereHas(
            'messages',
            fn ($q) => $q->where('sender_type', 'visitor')->where('is_read_by_operator', false)
        )->count();

        $activeSessionId = $request->query('session');
        $activeSession = $activeSessionId
            ? ChatSession::find((int) $activeSessionId)
            : $sessions->first();

        $messages = collect();
        if ($activeSession) {
            $activeSession->messages()
                ->where('sender_type', 'visitor')
                ->where('is_read_by_operator', false)
                ->update(['is_read_by_operator' => true]);

            $messages = $activeSession->messages()->get();
        }

        return view('operator.chat.index', compact(
            'sessions',
            'activeSession',
            'messages',
            'search',
            'statusFilter',
            'totalSessions',
            'openSessionsCount',
            'unreadSessionsCount'
        ));
    }

    public function reply(Request $request, int $id)
    {
        $session = ChatSession::findOrFail($id);

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $operator = Auth::guard('admin')->user() ?? Auth::guard('web')->user();

        ChatMessage::create([
            'id_chat_session'     => $session->id_chat_session,
            'sender_type'         => 'operator',
            'sender_name'         => $operator?->name ?? 'Operator Desa',
            'message'             => $validated['message'],
            'is_read_by_operator' => true,
        ]);

        $session->update([
            'mode'            => 'operator',
            'status'          => 'open',
            'last_message_at' => now(),
        ]);

        return redirect()->route('operator.chat.index', ['session' => $session->id_chat_session])
            ->with('success', 'Balasan operator terkirim.');
    }

    public function toggleStatus(int $id)
    {
        $session = ChatSession::findOrFail($id);
        $session->update([
            'status' => $session->status === 'open' ? 'closed' : 'open',
        ]);

        return redirect()->route('operator.chat.index', ['session' => $session->id_chat_session])
            ->with('success', 'Status sesi chat diperbarui.');
    }
}
