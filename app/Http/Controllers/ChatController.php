<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;
use App\Models\RtRwOfficial;
use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Get unread chat count for current user
     */
    public function getUnreadCount()
    {
        $unreadCount = Chat::whereJsonContains('participants', auth()->user()->email)
            ->withCount([
                'messages as unread_count' => function ($query) {
                    $query->where('user_email', '!=', auth()->user()->email)
                        ->where('is_read', false);
                }
            ])->get()->sum('unread_count');

        return response()->json(['count' => $unreadCount]);
    }

    /**
     * Get read status for messages in a chat
     */
    public function getReadStatus(Chat $chat)
    {
        $user = auth()->user();

        // Check if user is participant
        if (!$chat->isParticipant($user->email)) {
            abort(403);
        }

        // Get read status for user's messages
        $messages = $chat->messages()
            ->where('user_email', $user->email)
            ->get(['id', 'is_read']);

        $readStatus = [];
        foreach ($messages as $message) {
            $readStatus[$message->id] = $message->is_read;
        }

        return response()->json($readStatus);
    }

    public function index()
    {
        $user = auth()->user();

        // Get allowed users to chat with
        $allowedUserEmails = [];

        // If user is admin, they can chat with everyone
        if ($user->role === 'admin') {
            $allowedUserEmails = User::where('email', '!=', $user->email)
                ->whereNotNull('email_verified_at')
                ->pluck('email')
                ->toArray();
        } else {
            // 1. Get all admin users
            $adminEmails = User::where('role', 'admin')
                ->where('email', '!=', $user->email)
                ->whereNotNull('email_verified_at')
                ->pluck('email')
                ->toArray();
            $allowedUserEmails = array_merge($allowedUserEmails, $adminEmails);

            // 2. If user is RT/RW, get their residents
            if (in_array($user->role, ['rt', 'rw'])) {
                // Find the RT/RW official record for this user
                $rtRwOfficial = RtRwOfficial::where('user_email', $user->email)->first();

                if ($rtRwOfficial) {
                    // Get all residents under this RT/RW
                    $column = $rtRwOfficial->type . '_code'; // 'rt_code' or 'rw_code'
                    $residentUserEmails = Biodata::where($column, $rtRwOfficial->code)
                        ->whereHas('user', function ($query) use ($user) {
                            $query->where('email', '!=', $user->email)
                                ->whereNotNull('email_verified_at');
                        })
                        ->pluck('user_email')
                        ->toArray();

                    $allowedUserEmails = array_merge($allowedUserEmails, $residentUserEmails);
                }
            }

            // 3. Get RT/RW users connected to current user (for regular users)
            if ($user->biodata) {
                $rtRwUserEmails = [];

                // Get RT user
                if ($user->biodata->rt_code) {
                    $rtOfficial = RtRwOfficial::find($user->biodata->rt_code);
                    if ($rtOfficial && $rtOfficial->user_email) {
                        $rtRwUserEmails[] = $rtOfficial->user_email;
                    }
                }

                // Get RW user
                if ($user->biodata->rw_code) {
                    $rwOfficial = RtRwOfficial::find($user->biodata->rw_code);
                    if ($rwOfficial && $rwOfficial->user_email) {
                        $rtRwUserEmails[] = $rwOfficial->user_email;
                    }
                }

                $allowedUserEmails = array_merge($allowedUserEmails, $rtRwUserEmails);
            }

            // Remove duplicates and current user
            $allowedUserEmails = array_unique($allowedUserEmails);
            $allowedUserEmails = array_filter($allowedUserEmails, fn($email) => $email != $user->email);
        }

        // Get users
        $users = User::whereIn('email', $allowedUserEmails)
            ->whereNotNull('email_verified_at')
            ->with('biodata')
            ->get()
            ->sortBy(function ($u) {
                return $u->biodata->name ?? '';
            });

        // Get existing chats for current user
        $existingChats = Chat::forUser($user->email)
            ->active()
            ->with(['latestMessage.user'])
            ->get();

        // Add chat info and unread count to each user
        foreach ($users as $otherUser) {
            // Find existing private chat with this user
            $existingChat = $existingChats->first(function ($chat) use ($user, $otherUser) {
                return $chat->type === 'private' &&
                    in_array($user->email, $chat->participants) &&
                    in_array($otherUser->email, $chat->participants);
            });

            $otherUser->existing_chat = $existingChat;
            $otherUser->unread_count = $existingChat ? $existingChat->getUnreadCount($user->email) : 0;
            $otherUser->last_message = $existingChat ? $existingChat->latestMessage : null;
        }

        return view('chat.index', compact('users'));
    }

    public function getChatWithUser(User $user)
    {
        $user->load('biodata');
        $currentUser = auth()->user();

        // Check if current user can chat with target user
        if (!$this->canChatWith($currentUser->email, $user->email)) {
            abort(403, 'Anda tidak memiliki akses untuk chat dengan user ini.');
        }

        $chat = Chat::createPrivateChat($currentUser->email, $user->email, "Chat dengan {$user->name}");

        $chat->markAsRead($currentUser->email);

        $messages = $chat->messages()->with('user')->get();

        return response()->json([
            'chat_id' => $chat->id,
            'user' => [
                'name' => $user->name,
                'initials' => $user->initials,
                'is_online' => $user->isOnline(),
                'last_active_text' => $user->last_active_text,
            ],
            'messages' => $messages,
        ]);
    }

    public function show(Chat $chat)
    {
        $user = auth()->user();

        // Check if user is participant
        if (!$chat->isParticipant($user->email)) {
            abort(403, 'Anda tidak memiliki akses ke chat ini.');
        }

        // Mark messages as read
        $chat->markAsRead($user->email);

        // Load messages with users
        $messages = $chat->messages()->with('user')->get();

        // Get participants
        $participants = $chat->getParticipantUsers();

        return view('chat.show', compact('chat', 'messages', 'participants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:private,group,announcement',
            'title' => 'required|string|max:255',
            'participants' => 'required_if:type,group|array',
            'participants.*' => 'exists:users,email',
        ]);

        $user = auth()->user();

        switch ($request->type) {
            case 'private':
                if (count($request->participants) !== 1) {
                    return back()->with('error', 'Chat private hanya bisa dengan 1 orang.');
                }
                $chat = Chat::createPrivateChat($user->email, $request->participants[0], $request->title);
                break;

            case 'group':
                $chat = Chat::createGroupChat($user->email, $request->participants, $request->title);
                break;

            case 'announcement':
                $chat = Chat::createAnnouncementChat($user->email, $request->title);
                break;
        }

        return redirect()->route('chat.show', $chat)->with('success', 'Chat berhasil dibuat.');
    }

    public function sendMessage(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'chat_id' => 'required|exists:chats,id',
            'message' => 'required_without:file|string|max:1000',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        $chat = Chat::where('id', $request->chat_id)->firstOrFail();

        // Check if user is participant
        if (!$chat->isParticipant($user->email)) {
            abort(403, 'Anda tidak memiliki akses ke chat ini.');
        }

        $messageData = [
            'id' => \Illuminate\Support\Str::uuid(),
            'chat_uuid' => $chat->id,
            'user_email' => $user->email,
            'message' => $request->message ?? '',
            'type' => 'text',
        ];

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('chat-files', $fileName, 'public');

            $messageData['type'] = $this->getFileType($file);
            $messageData['file_path'] = $filePath;
            $messageData['file_name'] = $file->getClientOriginalName();
            $messageData['message'] = $messageData['message'] ?: 'File: ' . $file->getClientOriginalName();
        }

        $message = ChatMessage::create($messageData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('user.biodata'),
            ]);
        }

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    public function getMessages(Chat $chat)
    {
        $user = auth()->user();

        // Check if user is participant
        if (!$chat->isParticipant($user->email)) {
            abort(403);
        }

        // Mark messages as read
        $chat->markAsRead($user->email);

        $messages = $chat->messages()->with('user')->get();

        return response()->json($messages);
    }

    public function create()
    {
        $user = auth()->user();

        // Get allowed users to chat with
        $allowedUserEmails = [];

        // 1. Get all admin users
        $adminEmails = User::where('role', 'admin')
            ->where('email', '!=', $user->email)
            ->whereNotNull('email_verified_at')
            ->pluck('email')
            ->toArray();
        $allowedUserEmails = array_merge($allowedUserEmails, $adminEmails);

        // 2. If user is RT/RW, get their residents
        if (in_array($user->role, ['rt', 'rw'])) {
            // Find the RT/RW official record for this user
            $rtRwOfficial = RtRwOfficial::where('user_email', $user->email)->first();

            if ($rtRwOfficial) {
                // Get all residents under this RT/RW
                $column = $rtRwOfficial->type . '_code'; // 'rt_code' or 'rw_code'
                $residentUserEmails = Biodata::where($column, $rtRwOfficial->code)
                    ->whereHas('user', function ($query) use ($user) {
                        $query->where('email', '!=', $user->email)
                            ->whereNotNull('email_verified_at');
                    })
                    ->pluck('user_email')
                    ->toArray();

                $allowedUserEmails = array_merge($allowedUserEmails, $residentUserEmails);
            }
        }

        // 3. Get RT/RW users connected to current user (for regular users)
        if ($user->biodata) {
            $rtRwUserEmails = [];

            // Get RT user
            if ($user->biodata->rt_code) {
                $rtOfficial = RtRwOfficial::find($user->biodata->rt_code);
                if ($rtOfficial && $rtOfficial->user_email) {
                    $rtRwUserEmails[] = $rtOfficial->user_email;
                }
            }

            // Get RW user
            if ($user->biodata->rw_code) {
                $rwOfficial = RtRwOfficial::find($user->biodata->rw_code);
                if ($rwOfficial && $rwOfficial->user_email) {
                    $rtRwUserEmails[] = $rwOfficial->user_email;
                }
            }

            $allowedUserEmails = array_merge($allowedUserEmails, $rtRwUserEmails);
        }

        // Remove duplicates and current user
        $allowedUserEmails = array_unique($allowedUserEmails);
        $allowedUserEmails = array_filter($allowedUserEmails, fn($email) => $email != $user->email);

        // Get users
        $users = User::whereIn('users.email', $allowedUserEmails)
            ->whereNotNull('email_verified_at')
            ->join('biodatas', 'users.email', '=', 'biodatas.user_email')
            ->select('users.*')
            ->orderBy('biodatas.name')
            ->get();

        return view('chat.create', compact('users'));
    }

    public function startPrivateChat(User $user)
    {
        $currentUser = auth()->user();

        // Check if current user can chat with target user
        if (!$this->canChatWith($currentUser->email, $user->email)) {
            return redirect()->route('chat.index')->with('error', 'Anda tidak memiliki akses untuk chat dengan user ini.');
        }

        // Create or get existing private chat
        $chat = Chat::createPrivateChat($currentUser->email, $user->email, "Chat dengan {$user->name}");

        return redirect()->route('chat.show', $chat);
    }

    private function getFileType($file)
    {
        $mimeType = $file->getMimeType();

        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }

        return 'file';
    }

    public function downloadFile(ChatMessage $message)
    {
        $user = auth()->user();

        // Check if user is participant of the chat
        if (!$message->chat->isParticipant($user->email)) {
            abort(403);
        }

        if (!$message->file_path || !Storage::disk('public')->exists($message->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($message->file_path, $message->file_name);
    }

    public function addParticipant(Request $request, Chat $chat)
    {
        $user = auth()->user();

        // Only creator or admin can add participants
        if ($chat->created_by_email !== $user->email && !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'user_email' => 'required|exists:users,email',
        ]);

        $chat->addParticipant($request->user_email);

        return back()->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function removeParticipant(Request $request, Chat $chat)
    {
        $user = auth()->user();

        // Only creator or admin can remove participants
        if ($chat->created_by_email !== $user->email && !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'user_email' => 'required|exists:users,email',
        ]);

        $chat->removeParticipant($request->user_email);

        return back()->with('success', 'Peserta berhasil dihapus.');
    }

    public function leaveChat(Chat $chat)
    {
        $user = auth()->user();

        if (!$chat->isParticipant($user->email)) {
            abort(403);
        }

        $chat->removeParticipant($user->email);

        return redirect()->route('chat.index')->with('success', 'Anda telah keluar dari chat.');
    }

    /**
     * Check if current user is allowed to chat with target user
     */
    private function canChatWith($currentUserEmail, $targetUserEmail)
    {
        $currentUser = User::where('email', $currentUserEmail)->first();
        $targetUser = User::where('email', $targetUserEmail)->first();

        if (!$currentUser || !$targetUser) {
            return false;
        }

        // Admins can chat with everyone
        if ($currentUser->role === 'admin') {
            return true;
        }

        // Check if target user is admin
        if ($targetUser->role === 'admin') {
            return true;
        }

        // Check if target user is the RT or RW connected to current user
        if ($currentUser->biodata) {
            // Check RT
            if ($currentUser->biodata->rt_code) {
                $rtOfficial = RtRwOfficial::find($currentUser->biodata->rt_code);
                if ($rtOfficial && $rtOfficial->user_email == $targetUserEmail) {
                    return true;
                }
            }

            // Check RW
            if ($currentUser->biodata->rw_code) {
                $rwOfficial = RtRwOfficial::find($currentUser->biodata->rw_code);
                if ($rwOfficial && $rwOfficial->user_email == $targetUserEmail) {
                    return true;
                }
            }
        }

        // For RT/RW users, check if they can chat with their residents
        if (in_array($currentUser->role, ['rt', 'rw'])) {
            // Find the RT/RW official record for current user
            $rtRwOfficial = RtRwOfficial::where('user_email', $currentUserEmail)->first();

            if ($rtRwOfficial && $targetUser->biodata) {
                // Check if target user is a resident under this RT/RW
                $column = $rtRwOfficial->type . '_code'; // 'rt_code' or 'rw_code'
                if ($targetUser->biodata->$column == $rtRwOfficial->code) {
                    return true;
                }
            }
        }

        // Check if target user is RT/RW of current user (reverse check)
        if (in_array($targetUser->role, ['rt', 'rw']) && $currentUser->biodata) {
            // Check if target user is RT/RW of current user
            if ($currentUser->biodata->rt_code) {
                $rtOfficial = RtRwOfficial::where('user_email', $targetUserEmail)->first();
                if ($rtOfficial && $rtOfficial->code == $currentUser->biodata->rt_code) {
                    return true;
                }
            }

            if ($currentUser->biodata->rw_code) {
                $rwOfficial = RtRwOfficial::where('user_email', $targetUserEmail)->first();
                if ($rwOfficial && $rwOfficial->code == $currentUser->biodata->rw_code) {
                    return true;
                }
            }
        }

        return false;
    }
}
