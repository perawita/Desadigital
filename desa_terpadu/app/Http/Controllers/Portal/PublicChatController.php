<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\PortalSetting;
use App\Services\DesaChatModelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PublicChatController extends Controller
{
    public function index(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $chatSession = $this->resolveChatSession($request);
        $messages = $chatSession->messages()->get();

        return view('portal.chat', compact('portal', 'chatSession', 'messages'));
    }

    public function messages(Request $request)
    {
        $chatSession = $this->resolveChatSession($request);
        $messages = $chatSession->messages()->get()->map(fn (ChatMessage $m) => [
            'id'          => $m->id_chat_message,
            'sender_type' => $m->sender_type,
            'sender_name' => $m->sender_name,
            'message'     => $m->message,
            'time'        => $m->created_at?->format('H:i'),
        ]);

        return response()->json([
            'mode'     => $chatSession->mode,
            'status'   => $chatSession->status,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, DesaChatModelService $modelService)
    {
        $validated = $request->validate([
            'message'      => 'required|string|max:2000',
            'visitor_name' => 'nullable|string|max:120',
            'mode'         => 'nullable|in:model,operator',
        ]);

        $chatSession = $this->resolveChatSession($request);

        if (!empty($validated['visitor_name'])) {
            $chatSession->visitor_name = $validated['visitor_name'];
        }
        if (!empty($validated['mode'])) {
            $chatSession->mode = $validated['mode'];
        }
        if ($chatSession->status === 'closed') {
            $chatSession->status = 'open';
        }
        $chatSession->last_message_at = now();
        $chatSession->save();

        $visitorMsg = ChatMessage::create([
            'id_chat_session'     => $chatSession->id_chat_session,
            'sender_type'         => 'visitor',
            'sender_name'         => $chatSession->visitor_name,
            'message'             => $validated['message'],
            'is_read_by_operator' => false,
        ]);

        $replyMsg = null;
        if ($chatSession->mode === 'model') {
            $replyText = $modelService->reply($validated['message']);
            $replyMsg = ChatMessage::create([
                'id_chat_session'     => $chatSession->id_chat_session,
                'sender_type'         => 'model',
                'sender_name'         => 'Asisten Model Desa',
                'message'             => $replyText,
                'is_read_by_operator' => true,
            ]);
            $chatSession->update(['last_message_at' => now()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'mode'    => $chatSession->mode,
                'visitor' => [
                    'id'          => $visitorMsg->id_chat_message,
                    'sender_type' => $visitorMsg->sender_type,
                    'sender_name' => $visitorMsg->sender_name,
                    'message'     => $visitorMsg->message,
                    'time'        => $visitorMsg->created_at?->format('H:i'),
                ],
                'reply'   => $replyMsg ? [
                    'id'          => $replyMsg->id_chat_message,
                    'sender_type' => $replyMsg->sender_type,
                    'sender_name' => $replyMsg->sender_name,
                    'message'     => $replyMsg->message,
                    'time'        => $replyMsg->created_at?->format('H:i'),
                ] : null,
            ]);
        }

        return redirect()->route('portal.chat');
    }

    public function switchMode(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'required|in:model,operator',
        ]);

        $chatSession = $this->resolveChatSession($request);
        $chatSession->update([
            'mode'   => $validated['mode'],
            'status' => 'open',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['mode' => $chatSession->mode]);
        }

        return redirect()->route('portal.chat')->with('success', 'Mode chat diubah ke ' . ($validated['mode'] === 'operator' ? 'Operator Desa' : 'Asisten Model') . '.');
    }

    private function resolveChatSession(Request $request): ChatSession
    {
        $token = $request->session()->get('desa_chat_token');
        $user = Auth::guard('web')->user();

        if ($token) {
            $existing = ChatSession::where('session_token', $token)->first();
            if ($existing) {
                if ($user && !$existing->id_user) {
                    $existing->update([
                        'id_user'      => $user->id_user,
                        'visitor_name' => $user->name,
                    ]);
                }

                return $existing;
            }
        }

        $newToken = Str::random(40);
        $request->session()->put('desa_chat_token', $newToken);

        return ChatSession::create([
            'session_token'   => $newToken,
            'id_user'         => $user?->id_user,
            'visitor_name'    => $user?->name ?? 'Warga / Pengunjung',
            'mode'            => 'model',
            'status'          => 'open',
            'last_message_at' => now(),
        ]);
    }
}
