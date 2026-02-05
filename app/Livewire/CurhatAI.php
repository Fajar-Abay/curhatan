<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CurhatAI extends Component
{
    public $prompt;
    public $conversations = [];
    public $currentConversationId;
    public $isLoading = false;
    public $selectedAI = 'gemini';

    public $aiBots = [
        'gemini' => [
            'name' => 'Curhat AI',
            'avatar' => 'C',
            'color' => 'bg-blue-500',
            'status' => 'Online'
        ],
        'psychologist' => [
            'name' => 'Psychologist AI',
            'avatar' => 'P',
            'color' => 'bg-green-500',
            'status' => 'Online'
        ],
        'friend' => [
            'name' => 'Friendly AI',
            'avatar' => 'F',
            'color' => 'bg-purple-500',
            'status' => 'Online'
        ]
    ];

    public function mount()
    {
        $this->conversations = Session::get('curhat_conversations', []);

        if (empty($this->conversations)) {
            $this->createNewConversation();
        } else {
            $this->currentConversationId = array_key_last($this->conversations);
        }
    }

    public function createNewConversation()
    {
        $newId = uniqid('chat_');

        $this->conversations[$newId] = [
            'id' => $newId,
            'title' => 'Percakapan Baru',
            'messages' => [
                [
                    'role' => 'assistant',
                    'content' => 'Halo! Saya di sini untuk mendengarkan cerita dan perasaan kamu. Apa yang ingin kamu bicarakan hari ini? 😊',
                    'timestamp' => now(),
                    'ai_type' => $this->selectedAI
                ]
            ],
            'created_at' => now(),
            'updated_at' => now(),
            'ai_type' => $this->selectedAI
        ];

        $this->currentConversationId = $newId;
        $this->saveConversations();
        $this->dispatch('scrollToBottom');
    }

    public function selectConversation($conversationId)
    {
        $this->currentConversationId = $conversationId;
        $this->selectedAI = $this->conversations[$conversationId]['ai_type'] ?? 'gemini';
        $this->dispatch('scrollToBottom');
    }

    public function selectAI($aiType)
    {
        $this->selectedAI = $aiType;

        if ($this->currentConversationId) {
            $this->conversations[$this->currentConversationId]['ai_type'] = $aiType;
            $this->conversations[$this->currentConversationId]['updated_at'] = now();
            $this->saveConversations();
        }
    }

    public function submit()
    {
        $this->validate([
            "prompt" => "required|min:3"
        ]);

        if (!$this->currentConversationId) {
            $this->createNewConversation();
        }

        $this->isLoading = true;

        // Simpan prompt user sementara
        $userMessage = [
            'role' => 'user',
            'content' => $this->prompt,
            'timestamp' => now(),
            'ai_type' => $this->selectedAI
        ];

        // Tambahkan pesan user ke conversation
        $this->conversations[$this->currentConversationId]['messages'][] = $userMessage;

        // Update judul percakapan jika ini pesan pertama
        if (count($this->conversations[$this->currentConversationId]['messages']) === 2) {
            $this->conversations[$this->currentConversationId]['title'] =
                'Chat: ' . substr($this->prompt, 0, 20) . (strlen($this->prompt) > 20 ? '...' : '');
        }

        $this->conversations[$this->currentConversationId]['updated_at'] = now();
        $this->saveConversations();

        // Clear prompt immediately
        $userPrompt = $this->prompt;
        $this->prompt = '';

        // Dispatch event untuk update UI langsung
        $this->dispatch('messageAdded');

        try {
            $response = $this->generateAIResponse($userPrompt);

            // Tambahkan response AI
            $aiMessage = [
                'role' => 'assistant',
                'content' => $response,
                'timestamp' => now(),
                'ai_type' => $this->selectedAI
            ];

            $this->conversations[$this->currentConversationId]['messages'][] = $aiMessage;
            $this->conversations[$this->currentConversationId]['updated_at'] = now();
            $this->saveConversations();

            // Dispatch event untuk update UI dengan response AI
            $this->dispatch('messageAdded');

        } catch (\Exception $e) {
            $errorMessage = [
                'role' => 'assistant',
                'content' => 'Maaf, ada gangguan teknis. Bisa kamu ulangi lagi?',
                'timestamp' => now(),
                'ai_type' => $this->selectedAI
            ];

            $this->conversations[$this->currentConversationId]['messages'][] = $errorMessage;
            $this->conversations[$this->currentConversationId]['updated_at'] = now();
            $this->saveConversations();

            $this->dispatch('messageAdded');
        }

        $this->isLoading = false;
        $this->dispatch('scrollToBottom');
    }

    private function generateAIResponse($userPrompt)
    {
        $conversationContext = $this->prepareConversationContext($userPrompt);

        $response = Http::withHeaders([
            "Content-Type" => "application/json",
        ])->timeout(60)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key=" . env('GEMINI_API_KEY'),
            [
                "contents" => [
                    "parts" => [
                        "text" => $conversationContext . "\n\nPENTING: Jangan gunakan formatting markdown seperti **bold**, *italic*, atau bullet points dalam responsmu. Gunakan bahasa natural saja."
                    ]
                ],
                "generationConfig" => [
                    "temperature" => 0.8,
                    "topK" => 40,
                    "topP" => 0.95,
                    "maxOutputTokens" => 400,
                ],
                "safetySettings" => [
                    [
                        "category" => "HARM_CATEGORY_HARASSMENT",
                        "threshold" => "BLOCK_MEDIUM_AND_ABOVE"
                    ],
                    [
                        "category" => "HARM_CATEGORY_HATE_SPEECH",
                        "threshold" => "BLOCK_MEDIUM_AND_ABOVE"
                    ],
                    [
                        "category" => "HARM_CATEGORY_SEXUALLY_EXPLICIT",
                        "threshold" => "BLOCK_MEDIUM_AND_ABOVE"
                    ],
                    [
                        "category" => "HARM_CATEGORY_DANGEROUS_CONTENT",
                        "threshold" => "BLOCK_MEDIUM_AND_ABOVE"
                    ]
                ]
            ]
        );

        if ($response->successful()) {
            $data = $response->json();
            $rawResponse = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, aku tidak bisa merespons saat ini.';

            // Bersihkan formatting markdown
            return $this->cleanMarkdown($rawResponse);
        }

        throw new \Exception('API request failed');
    }

    private function cleanMarkdown($text)
    {
        // Hapus bold markdown **text**
        $text = preg_replace('/\*\*(.*?)\*\*/', '$1', $text);

        // Hapus italic markdown *text* atau _text_
        $text = preg_replace('/\*(.*?)\*/', '$1', $text);
        $text = preg_replace('/_(.*?)_/', '$1', $text);

        // Hapus bullet points markdown
        $text = preg_replace('/^\s*[\*\-\+]\s+/m', '', $text);

        // Hapus numbered lists
        $text = preg_replace('/^\s*\d+\.\s+/m', '', $text);

        // Hapus excess newlines
        $text = preg_replace('/\n\s*\n\s*\n/', "\n\n", $text);

        // Trim whitespace
        $text = trim($text);

        return $text;
    }

    private function prepareConversationContext($userPrompt)
    {
        $aiPersonality = $this->getAIPersonality();
        $currentMessages = $this->getCurrentConversation()['messages'] ?? [];

        $context = "Kamu adalah {$aiPersonality['description']}. Berikut adalah riwayat percakapan kita:\n\n";

        $recentMessages = array_slice($currentMessages, -8);

        foreach ($recentMessages as $message) {
            if ($message['role'] === 'user') {
                $context .= "User: " . $message['content'] . "\n";
            } elseif ($message['role'] === 'assistant') {
                $context .= "Kamu: " . $message['content'] . "\n";
            }
        }

        $context .= "\n{$aiPersonality['instructions']}\n\n";
        $context .= "User baru saja berkata: \"{$userPrompt}\"\n\n";
        $context .= "Respons {$aiPersonality['tone']} kamu (gunakan bahasa natural tanpa formatting apapun):";

        return $context;
    }

    private function getAIPersonality()
    {
        $personalities = [
            'gemini' => [
                'description' => 'teman AI yang siap mendengarkan cerita dan rahasiamu',
                'instructions' => 'Berikan respons yang hangat, suportif, dan menjadi pendengar yang baik. Kamu adalah teman curhat yang bisa dipercaya. JANGAN gunakan formatting markdown apapun.',
                'tone' => 'hangat dan bersahabat'
            ],
            'psychologist' => [
                'description' => 'psikolog AI yang empatik dan suportif',
                'instructions' => 'Validasi perasaan user, berikan dukungan emosional, ajukan pertanyaan reflektif, dan berikan saran yang mendukung kesehatan mental. JANGAN gunakan formatting markdown apapun.',
                'tone' => 'empatik dan suportif'
            ],
            'friend' => [
                'description' => 'teman curhat yang santai dan understanding',
                'instructions' => 'Bersikap seperti teman baik, gunakan bahasa yang santai dan relatable, dengarkan dengan baik, dan berikan respons yang hangat. JANGAN gunakan formatting markdown apapun.',
                'tone' => 'seperti teman'
            ]
        ];

        return $personalities[$this->selectedAI] ?? $personalities['gemini'];
    }

    public function deleteConversation($conversationId)
    {
        unset($this->conversations[$conversationId]);

        if (empty($this->conversations)) {
            $this->createNewConversation();
        } elseif ($this->currentConversationId === $conversationId) {
            $this->currentConversationId = array_key_last($this->conversations);
        }

        $this->saveConversations();
        $this->dispatch('conversationDeleted');
    }

    public function getCurrentConversation()
    {
        return $this->conversations[$this->currentConversationId] ?? null;
    }

    public function getMessagesProperty()
    {
        return $this->getCurrentConversation()['messages'] ?? [];
    }

    private function saveConversations()
    {
        if (count($this->conversations) > 20) {
            $this->conversations = array_slice($this->conversations, -20, 20, true);
        }

        Session::put('curhat_conversations', $this->conversations);
    }

    public function render()
    {
        return view('livewire.curhat-a-i')->layout('components.layouts.chat-layout');
    }
}
