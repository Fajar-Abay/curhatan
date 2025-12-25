<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Message;
use Livewire\Component;
use App\Events\MessageSent;
use App\Events\MessageStatusUpdated;
use Illuminate\Support\Facades\Auth;

class ChatBK extends Component
{

    public $users;
    public $selectedUser;
    public $newMessage = '';
    public $messages = [];
    public $loginID;

    public function mount()
    {
        $this->loginID = Auth::id();

        $check = User::find($this->loginID);

        if ($check->type == "guru") {

            // Jika yang login adalah guru
            $this->users = User::where('id', '!=', $this->loginID)
                ->where('role', '!=', 'admin')
                ->get();

        } else {

            // Jika yang login bukan guru
            $this->users = User::where('id', '!=', $this->loginID)
                ->where('type', 'guru')
                ->where('role', '!=', 'admin')
                ->get();
        }

        $this->selectedUser = $this->users->first();

        if ($this->selectedUser) {
            $this->loadMessages();
            $this->markMessagesAsDelivered();
            $this->markMessagesAsRead();
        }
    }


    public function selectUser($id){
        $this->selectedUser = User::find($id);
        $this->loadMessages();
        $this->markMessagesAsDelivered();
        $this->markMessagesAsRead();
        $this->newMessage = "";
    }

    public function kirim(){
        if(empty(trim($this->newMessage))) {
            return;
        }

        $message = Message::create([
            "pengirim_id" => Auth::id(),
            "penerima_id" => $this->selectedUser->id,
            "pesan" => trim($this->newMessage),
            "status" => "sent",
        ]);

        // Broadcast message
        $message->load('pengirim');
        broadcast(new MessageSent($message));

        $this->newMessage = "";
        $this->loadMessages();
    }

    public function loadMessages()
    {
        if($this->selectedUser) {
            $this->messages = Message::where(function($query) {
                    $query->where('pengirim_id', Auth::id())
                          ->where('penerima_id', $this->selectedUser->id);
                })
                ->orWhere(function($query) {
                    $query->where('pengirim_id', $this->selectedUser->id)
                          ->where('penerima_id', Auth::id());
                })
                ->orderBy('created_at', 'asc')
                ->get();
        }
    }

    /**
     * Mark messages as delivered
     */
    public function markMessagesAsDelivered()
    {
        if($this->selectedUser) {
            $messages = Message::where('penerima_id', Auth::id())
                ->where('pengirim_id', $this->selectedUser->id)
                ->where('status', 'sent')
                ->get();

            foreach($messages as $message) {
                $message->update([
                    'status' => 'delivered',
                    'delivered_at' => now(),
                ]);

                broadcast(new MessageStatusUpdated($message->id, 'delivered', $message->penerima_id, $message->pengirim_id));
            }
        }
    }

    /**
     * Mark messages as read
     */
    public function markMessagesAsRead()
    {
        if($this->selectedUser) {
            $messages = Message::where('penerima_id', Auth::id())
                ->where('pengirim_id', $this->selectedUser->id)
                ->whereIn('status', ['sent', 'delivered'])
                ->get();

            foreach($messages as $message) {
                $message->update([
                    'status' => 'read',
                    'read_at' => now(),
                    'read' => true,
                ]);

                broadcast(new MessageStatusUpdated($message->id, 'read', $message->penerima_id, $message->pengirim_id));
            }
        }
    }


    public function updatedNewMessage($event){
     $this->dispatch('userTyping', userID: auth()->id(), selectedUserID: $this->selectedUser->id, userName: auth()->user()->name);
    }

    protected function getListeners()
    {
        return [
            "echo-private:chat.{$this->loginID},.MessageSent" => 'newMessageReceived',
            "echo-private:chat.{$this->loginID},.MessageStatusUpdated" => 'messageStatusUpdated',
        ];
    }

    public function newMessageReceived($payload)
    {
        // Cek jika pesan untuk chat yang sedang aktif
        if(isset($payload['pengirim_id']) && $payload['pengirim_id'] == $this->selectedUser->id) {
            $this->loadMessages();
            $this->markMessagesAsDelivered();
            $this->markMessagesAsRead();
        }
    }

    public function messageStatusUpdated($payload)
    {
        $this->loadMessages();
    }


    public function render()
    {
        return view('livewire.chat-b-k')->layout('components.layouts.chat-layout');
    }
}
