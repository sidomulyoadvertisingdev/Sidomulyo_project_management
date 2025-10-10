<?php

namespace Chatify\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Response;
use App\Models\ChMessage as Message;
use App\Models\ChFavorite as Favorite;
use Chatify\Facades\ChatifyMessenger as Chatify;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Events\GroupMessageSent; // ✅ [GroupChat]
use App\Models\Group; // ✅ [GroupChat]
use App\Models\GroupMember; // ✅ [GroupChat]

class MessagesController extends Controller
{
    protected $perPage = 30;

    /**
     * Auth for pusher private channels
     */
    public function pusherAuth(Request $request)
    {
        return Chatify::pusherAuth(
            $request->user(),
            Auth::user(),
            $request['channel_name'],
            $request['socket_id']
        );
    }

    /**
     * Fetch info by id (user or group)
     */
    public function idFetchData(Request $request)
    {
        $favorite = Chatify::inFavorite($request['id']);
        $fetch = null;
        $userAvatar = null;

        if ($request['type'] == 'user') {
            $fetch = User::find($request['id']);
            if ($fetch) {
                $userAvatar = Chatify::getUserWithAvatar($fetch)->avatar;
            }
        } elseif ($request['type'] == 'group') { // ✅ [GroupChat]
            $fetch = Group::with(['members.user'])->find($request['id']);
        }

        return Response::json([
            'favorite' => $favorite,
            'fetch' => $fetch,
            'user_avatar' => $userAvatar,
        ]);
    }

    /**
     * Download attachments
     */
    public function download($fileName)
    {
        $path = config('chatify.attachments.folder') . '/' . $fileName;
        if (Chatify::storage()->exists($path)) {
            return response()->json([
                'file_name' => $fileName,
                'download_path' => Chatify::storage()->url($path)
            ], 200);
        }
        return response()->json([
            'message' => "File not found or deleted!"
        ], 404);
    }

    /**
     * Send message (user or group)
     */
    public function send(Request $request)
    {
        $error = (object)['status' => 0, 'message' => null];
        $attachment = null;
        $attachment_title = null;

        // ✅ [GroupChat] Check group or user mode
        $isGroup = $request->has('group_id');

        // === Handle Attachment ===
        if ($request->hasFile('file')) {
            $allowed = array_merge(Chatify::getAllowedImages(), Chatify::getAllowedFiles());
            $file = $request->file('file');

            if ($file->getSize() < Chatify::getMaxUploadSize()) {
                if (in_array(strtolower($file->extension()), $allowed)) {
                    $attachment_title = $file->getClientOriginalName();
                    $attachment = Str::uuid() . "." . $file->extension();
                    $file->storeAs(config('chatify.attachments.folder'), $attachment, config('chatify.storage_disk_name'));
                } else {
                    $error->status = 1;
                    $error->message = "File extension not allowed!";
                }
            } else {
                $error->status = 1;
                $error->message = "File size too large!";
            }
        }

        // === SAVE MESSAGE ===
        if (!$error->status) {
            $message = new Message();
            $message->type = $isGroup ? 'group' : 'user';
            $message->from_id = Auth::id();
            $message->to_id = $isGroup ? null : $request['id'];
            $message->group_id = $isGroup ? $request['group_id'] : null; // ✅ [GroupChat]
            $message->body = htmlentities(trim($request['message']), ENT_QUOTES, 'UTF-8');
            $message->attachment = $attachment
                ? json_encode((object)[
                    'new_name' => $attachment,
                    'old_name' => htmlentities(trim($attachment_title), ENT_QUOTES, 'UTF-8'),
                ])
                : null;
            $message->save();

            $messageData = Chatify::parseMessage($message);

            // === PUSH TO PUSHER ===
            if ($isGroup) { // ✅ [GroupChat]
                $group = Group::with('members.user')->find($request['group_id']);
                if ($group) {
                    broadcast(new GroupMessageSent($group, Auth::user(), $message->body))->toOthers();
                }
            } else {
                if (Auth::id() != $request['id']) {
                    Chatify::push("private-chatify." . $request['id'], 'messaging', [
                        'from_id' => Auth::id(),
                        'to_id' => $request['id'],
                        'message' => $messageData
                    ]);
                }
            }
        }

        return Response::json([
            'status' => '200',
            'error' => $error,
            'message' => $messageData ?? [],
            'tempID' => $request['temporaryMsgId'] ?? null,
        ]);
    }

    /**
     * Fetch messages (user or group)
     */
    public function fetch(Request $request)
    {
        // ✅ [GroupChat] Fetch by group_id or user_id
        if ($request->has('group_id')) {
            $messages = Message::where('group_id', $request['group_id'])
                ->with('fromUser:id,name')
                ->orderBy('created_at', 'asc')
                ->get();

            return Response::json([
                'total' => count($messages),
                'messages' => $messages,
            ]);
        }

        // === Default user-to-user messages ===
        $query = Chatify::fetchMessagesQuery($request['id'])->latest();
        $messages = $query->paginate($request->per_page ?? $this->perPage);
        return Response::json([
            'total' => $messages->total(),
            'last_page' => $messages->lastPage(),
            'messages' => $messages->items(),
        ]);
    }

    /** Seen messages */
    public function seen(Request $request)
    {
        $seen = Chatify::makeSeen($request['id']);
        return Response::json(['status' => $seen], 200);
    }

    /** Get contacts */
    public function getContacts(Request $request)
    {
        $users = Message::join('users', function ($join) {
            $join->on('ch_messages.from_id', '=', 'users.id')
                ->orOn('ch_messages.to_id', '=', 'users.id');
        })
            ->where(function ($q) {
                $q->where('ch_messages.from_id', Auth::id())
                    ->orWhere('ch_messages.to_id', Auth::id());
            })
            ->where('users.id', '!=', Auth::id())
            ->select('users.*', DB::raw('MAX(ch_messages.created_at) as max_created_at'))
            ->orderBy('max_created_at', 'desc')
            ->groupBy('users.id')
            ->paginate($request->per_page ?? $this->perPage);

        return response()->json([
            'contacts' => $users->items(),
            'total' => $users->total(),
            'last_page' => $users->lastPage(),
        ]);
    }

    /** Favorites */
    public function favorite(Request $request)
    {
        $userId = $request['user_id'];
        $favoriteStatus = Chatify::inFavorite($userId) ? 0 : 1;
        Chatify::makeInFavorite($userId, $favoriteStatus);

        return Response::json(['status' => $favoriteStatus], 200);
    }

    public function getFavorites(Request $request)
    {
        $favorites = Favorite::where('user_id', Auth::id())->get();
        foreach ($favorites as $favorite) {
            $favorite->user = User::find($favorite->favorite_id);
        }
        return Response::json([
            'total' => count($favorites),
            'favorites' => $favorites,
        ], 200);
    }

    /** Search */
    public function search(Request $request)
    {
        $input = trim(filter_var($request['input']));
        $records = User::where('id', '!=', Auth::id())
            ->where('name', 'LIKE', "%{$input}%")
            ->paginate($request->per_page ?? $this->perPage);

        foreach ($records->items() as $index => $record) {
            $records[$index] += Chatify::getUserWithAvatar($record);
        }

        return Response::json([
            'records' => $records->items(),
            'total' => $records->total(),
            'last_page' => $records->lastPage(),
        ], 200);
    }

    /** Shared photos */
    public function sharedPhotos(Request $request)
    {
        $images = Chatify::getSharedPhotos($request['user_id']);
        foreach ($images as $image) {
            $image = asset(config('chatify.attachments.folder') . $image);
        }
        return Response::json(['shared' => $images], 200);
    }

    /** Delete conversation */
    public function deleteConversation(Request $request)
    {
        $delete = Chatify::deleteConversation($request['id']);
        return Response::json(['deleted' => $delete ? 1 : 0], 200);
    }

    /** Update settings */
    public function updateSettings(Request $request)
    {
        $msg = null;
        $error = $success = 0;

        if ($request['dark_mode']) {
            $request['dark_mode'] == "dark"
                ? User::where('id', Auth::id())->update(['dark_mode' => 1])
                : User::where('id', Auth::id())->update(['dark_mode' => 0]);
        }

        if ($request['messengerColor']) {
            User::where('id', Auth::id())->update(['messenger_color' => trim($request['messengerColor'])]);
        }

        if ($request->hasFile('avatar')) {
            $allowed_images = Chatify::getAllowedImages();
            $file = $request->file('avatar');

            if ($file->getSize() < Chatify::getMaxUploadSize()) {
                if (in_array(strtolower($file->extension()), $allowed_images)) {
                    if (Auth::user()->avatar != config('chatify.user_avatar.default')) {
                        $path = Chatify::getUserAvatarUrl(Auth::user()->avatar);
                        if (Chatify::storage()->exists($path)) {
                            Chatify::storage()->delete($path);
                        }
                    }
                    $avatar = Str::uuid() . "." . $file->extension();
                    User::where('id', Auth::id())->update(['avatar' => $avatar]);
                    $file->storeAs(config('chatify.user_avatar.folder'), $avatar, config('chatify.storage_disk_name'));
                    $success = 1;
                } else {
                    $msg = "File extension not allowed!";
                    $error = 1;
                }
            } else {
                $msg = "File too large!";
                $error = 1;
            }
        }

        return Response::json([
            'status' => $success,
            'error' => $error,
            'message' => $error ? $msg : 0,
        ], 200);
    }

    /** Set active status */
    public function setActiveStatus(Request $request)
    {
        $status = User::where('id', Auth::id())
            ->update(['active_status' => $request['status'] > 0 ? 1 : 0]);
        return Response::json(['status' => $status], 200);
    }
}
