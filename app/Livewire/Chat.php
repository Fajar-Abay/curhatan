<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use App\Events\MessageStatusUpdated;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Chat extends Component
{
    public $users;
    public $selectedUser;
    public $newMessage = '';
    public $messages = [];
    public $loginID;
    public function mount(){
        $this->loginID = Auth::id();
        $this->users = User::where("id", "!=", Auth::id())->get();
        $this->selectedUser = $this->users->first();

        if($this->selectedUser) {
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
            $messages = Message::where(function($query) {
                    $query->where('pengirim_id', Auth::id())
                          ->where('penerima_id', $this->selectedUser->id);
                })
                ->orWhere(function($query) {
                    $query->where('pengirim_id', $this->selectedUser->id)
                          ->where('penerima_id', Auth::id());
                })
                ->orderBy('created_at', 'asc')
                ->limit(config('chat.message_load_limit', 50))
                ->get();

            $this->messages = $messages;
        }
    }

    /**
     * Mark messages as delivered when user opens chat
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

                // Broadcast status update
                broadcast(new MessageStatusUpdated(
                    $message->id,
                    'delivered',
                    $message->penerima_id,
                    $message->pengirim_id
                ));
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

                // Broadcast status update
                broadcast(new MessageStatusUpdated(
                    $message->id,
                    'read',
                    $message->penerima_id,
                    $message->pengirim_id
                ));
            }
        }
    }

    public function updatedNewMessage($event){
        broadcast(new \App\Events\UserTyping(auth()->id(), auth()->user()->name, $this->selectedUser->id));
    }

    protected function getListeners()
    {
        return [
            "echo-private:chat.{$this->loginID},.MessageSent" => 'newMessageReceived',
            "echo-private:chat.{$this->loginID},.MessageStatusUpdated" => 'messageStatusUpdated',
            "refreshMessages" => 'loadMessages',
        ];
    }

    public function newMessageReceived($payload)
    {
        // Cek jika pesan untuk chat yang sedang aktif
        $pengirimId = $payload['pengirim_id'] ?? ($payload['message']['pengirim_id'] ?? null);

        if($pengirimId && (string)$pengirimId === (string)($this->selectedUser->id ?? '')) {
            $this->loadMessages();
            $this->markMessagesAsDelivered();
            $this->markMessagesAsRead();
            
            $this->dispatch('$refresh');
        }
    }

    public function messageStatusUpdated($payload)
    {
        // Update message status in current view
        $this->loadMessages();
    }

    public function render()
    {
        return view('livewire.chat')->layout('components.layouts.chat-layout');
    }
}
