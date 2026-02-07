<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;
use App\Models\RtRwOfficial;
use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontrolerObrolan extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get allowed users to chat with
        $allowedUserIds = [];
        
        // If user is admin, they can chat with everyone
        if ($user->role === 'admin') {
            $allowedUserIds = User::where('id', '!=', $user->id)
                ->whereNotNull('email_verified_at')
                ->pluck('id')
                ->toArray();
        } else {
            // 1. Get all admin users
            $adminIds = User::where('role', 'admin')
                ->where('id', '!=', $user->id)
                ->whereNotNull('email_verified_at')
                ->pluck('id')
                ->toArray();
            $allowedUserIds = array_merge($allowedUserIds, $adminIds);
            
            // 2. If user is RT/RW, get their residents
            if (in_array($user->role, ['rt', 'rw'])) {
                // Find the RT/RW official record for this user
                $rtRwOfficial = RtRwOfficial::where('user_id', $user->id)->first();
                
                if ($rtRwOfficial) {
                    // Get all residents under this RT/RW
                    $column = $rtRwOfficial->type . '_id'; // 'rt_id' or 'rw_id'
                    $residentUserIds = Biodata::where($column, $rtRwOfficial->id)
                        ->whereHas('user', function($query) use ($user) {
                            $query->where('id', '!=', $user->id)
                                  ->whereNotNull('email_verified_at');
                        })
                        ->pluck('user_id')
                        ->toArray();
                    
                    $allowedUserIds = array_merge($allowedUserIds, $residentUserIds);
                }
            }
            
            // 3. Get RT/RW users connected to current user (for regular users)
            if ($user->biodata) {
                $rtRwUserIds = [];
                
                // Get RT user
                if ($user->biodata->rt_id) {
                    $rtOfficial = RtRwOfficial::find($user->biodata->rt_id);
                    if ($rtOfficial && $rtOfficial->user_id) {
                        $rtRwUserIds[] = $rtOfficial->user_id;
                    }
                }
                
                // Get RW user
                if ($user->biodata->rw_id) {
                    $rwOfficial = RtRwOfficial::find($user->biodata->rw_id);
                    if ($rwOfficial && $rwOfficial->user_id) {
                        $rtRwUserIds[] = $rwOfficial->user_id;
                    }
                }
                
                $allowedUserIds = array_merge($allowedUserIds, $rtRwUserIds);
            }
            
            // Remove duplicates and current user
            $allowedUserIds = array_unique($allowedUserIds);
            $allowedUserIds = array_filter($allowedUserIds, fn($id) => $id != $user->id);
        }
        
        // Get users
        $users = User::whereIn('users.id', $allowedUserIds)
            ->whereNotNull('email_verified_at')
            ->join('biodatas', 'users.id', '=', 'biodatas.user_id')
            ->select('users.*')
            ->orderBy('biodatas.name')
            ->get();

        // Get existing chats for current user
        $existingChats = Chat::forUser($user->id)
            ->active()
            ->with(['latestMessage.user'])
            ->get();

        // Add chat info and unread count to each user
        foreach ($users as $otherUser) {
            // Find existing private chat with this user
            $existingChat = $existingChats->first(function ($chat) use ($user, $otherUser) {
                return $chat->type === 'private' &&
                       in_array($user->id, $chat->participants) &&
                       in_array($otherUser->id, $chat->participants);
            });

            $otherUser->existing_chat = $existingChat;
            $otherUser->unread_count = $existingChat ? $existingChat->getUnreadCount($user->id) : 0;
            $otherUser->last_message = $existingChat ? $existingChat->latestMessage : null;
        }

        return view('chat.index', compact('users'));
    }

    public function getChatWithUser(User $user)
    {
        $currentUser = auth()->user();
        
        // Check if current user can chat with target user
        if (!$this->canChatWith($currentUser->id, $user->id)) {
            abort(403, 'Anda tidak memiliki akses untuk chat dengan user ini.');
        }
        
        $chat = Chat::createPrivateChat($currentUser->id, $user->id, "Chat dengan {$user->name}");

        $chat->markAsRead($currentUser->id);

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
        if (!$chat->isParticipant($user->id)) {
            abort(403, 'Anda tidak memiliki akses ke chat ini.');
        }

        // Mark messages as read
        $chat->markAsRead($user->id);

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
            'participants.*' => 'exists:users,id',
        ]);

        $user = auth()->user();

        switch ($request->type) {
            case 'private':
                if (count($request->participants) !== 1) {
                    return back()->with('error', 'Chat private hanya bisa dengan 1 orang.');
                }
                $chat = Chat::createPrivateChat($user->id, $request->participants[0], $request->title);
                break;

            case 'group':
                $chat = Chat::createGroupChat($user->id, $request->participants, $request->title);
                break;

            case 'announcement':
                $chat = Chat::createAnnouncementChat($user->id, $request->title);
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

        $chat = Chat::find($request->chat_id);

        // Check if user is participant
        if (!$chat->isParticipant($user->id)) {
            abort(403, 'Anda tidak memiliki akses ke chat ini.');
        }

        $messageData = [
            'chat_id' => $chat->id,
            'user_id' => $user->id,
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
        if (!$chat->isParticipant($user->id)) {
            abort(403);
        }

        // Mark messages as read
        $chat->markAsRead($user->id);

        $messages = $chat->messages()->with('user')->get();

        return response()->json($messages);
    }

    public function create()
    {
        $user = auth()->user();
        
        // Get allowed users to chat with
        $allowedUserIds = [];
        
        // 1. Get all admin users
        $adminIds = User::where('role', 'admin')
            ->where('id', '!=', $user->id)
            ->whereNotNull('email_verified_at')
            ->pluck('id')
            ->toArray();
        $allowedUserIds = array_merge($allowedUserIds, $adminIds);
        
        // 2. If user is RT/RW, get their residents
        if (in_array($user->role, ['rt', 'rw'])) {
            // Find the RT/RW official record for this user
            $rtRwOfficial = RtRwOfficial::where('user_id', $user->id)->first();
            
            if ($rtRwOfficial) {
                // Get all residents under this RT/RW
                $column = $rtRwOfficial->type . '_id'; // 'rt_id' or 'rw_id'
                $residentUserIds = Biodata::where($column, $rtRwOfficial->id)
                    ->whereHas('user', function($query) use ($user) {
                        $query->where('id', '!=', $user->id)
                              ->whereNotNull('email_verified_at');
                    })
                    ->pluck('user_id')
                    ->toArray();
                
                $allowedUserIds = array_merge($allowedUserIds, $residentUserIds);
            }
        }
        
        // 3. Get RT/RW users connected to current user (for regular users)
        if ($user->biodata) {
            $rtRwUserIds = [];
            
            // Get RT user
            if ($user->biodata->rt_id) {
                $rtOfficial = RtRwOfficial::find($user->biodata->rt_id);
                if ($rtOfficial && $rtOfficial->user_id) {
                    $rtRwUserIds[] = $rtOfficial->user_id;
                }
            }
            
            // Get RW user
            if ($user->biodata->rw_id) {
                $rwOfficial = RtRwOfficial::find($user->biodata->rw_id);
                if ($rwOfficial && $rwOfficial->user_id) {
                    $rtRwUserIds[] = $rwOfficial->user_id;
                }
            }
            
            $allowedUserIds = array_merge($allowedUserIds, $rtRwUserIds);
        }
        
        // Remove duplicates and current user
        $allowedUserIds = array_unique($allowedUserIds);
        $allowedUserIds = array_filter($allowedUserIds, fn($id) => $id != $user->id);
        
        // Get users
        $users = User::whereIn('users.id', $allowedUserIds)
            ->whereNotNull('email_verified_at')
            ->join('biodatas', 'users.id', '=', 'biodatas.user_id')
            ->select('users.*')
            ->orderBy('biodatas.name')
            ->get();

        return view('chat.create', compact('users'));
    }

    public function startPrivateChat(User $user)
    {
        $currentUser = auth()->user();
        
        // Check if current user can chat with target user
        if (!$this->canChatWith($currentUser->id, $user->id)) {
            return redirect()->route('chat.index')->with('error', 'Anda tidak memiliki akses untuk chat dengan user ini.');
        }

        // Create or get existing private chat
        $chat = Chat::createPrivateChat($currentUser->id, $user->id, "Chat dengan {$user->name}");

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
        if (!$message->chat->isParticipant($user->id)) {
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
        if ($chat->created_by !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $chat->addParticipant($request->user_id);

        return back()->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function removeParticipant(Request $request, Chat $chat)
    {
        $user = auth()->user();

        // Only creator or admin can remove participants
        if ($chat->created_by !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $chat->removeParticipant($request->user_id);

        return back()->with('success', 'Peserta berhasil dihapus.');
    }

    public function leaveChat(Chat $chat)
    {
        $user = auth()->user();

        if (!$chat->isParticipant($user->id)) {
            abort(403);
        }

        $chat->removeParticipant($user->id);

        return redirect()->route('chat.index')->with('success', 'Anda telah keluar dari chat.');
    }
    
    /**
     * Check if current user is allowed to chat with target user
     */
    private function canChatWith($currentUserId, $targetUserId)
    {
        $currentUser = User::find($currentUserId);
        $targetUser = User::find($targetUserId);
        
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
            if ($currentUser->biodata->rt_id) {
                $rtOfficial = RtRwOfficial::find($currentUser->biodata->rt_id);
                if ($rtOfficial && $rtOfficial->user_id == $targetUserId) {
                    return true;
                }
            }
            
            // Check RW
            if ($currentUser->biodata->rw_id) {
                $rwOfficial = RtRwOfficial::find($currentUser->biodata->rw_id);
                if ($rwOfficial && $rwOfficial->user_id == $targetUserId) {
                    return true;
                }
            }
        }
        
        // For RT/RW users, check if they can chat with their residents
        if (in_array($currentUser->role, ['rt', 'rw'])) {
            // Find the RT/RW official record for current user
            $rtRwOfficial = RtRwOfficial::where('user_id', $currentUserId)->first();
            
            if ($rtRwOfficial && $targetUser->biodata) {
                // Check if target user is a resident under this RT/RW
                $column = $rtRwOfficial->type . '_id'; // 'rt_id' or 'rw_id'
                if ($targetUser->biodata->$column == $rtRwOfficial->id) {
                    return true;
                }
            }
        }
        
        // Check if target user is RT/RW of current user (reverse check)
        if (in_array($targetUser->role, ['rt', 'rw']) && $currentUser->biodata) {
            // Check if target user is RT/RW of current user
            if ($currentUser->biodata->rt_id) {
                $rtOfficial = RtRwOfficial::where('user_id', $targetUserId)->first();
                if ($rtOfficial && $rtOfficial->id == $currentUser->biodata->rt_id) {
                    return true;
                }
            }
            
            if ($currentUser->biodata->rw_id) {
                $rwOfficial = RtRwOfficial::where('user_id', $targetUserId)->first();
                if ($rwOfficial && $rwOfficial->id == $currentUser->biodata->rw_id) {
                    return true;
                }
            }
        }
        
        return false;
    }
}
