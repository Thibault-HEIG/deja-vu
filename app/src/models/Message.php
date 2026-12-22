<?php
require_once __DIR__ . '/../renderer.php';

/**
 * Message class for errors, warning, information, and success messages.
 * Holds translation keys only: components/message.php translates them.
 */

class Message {
    private string $type; // USE STRICTLY : 'error', 'warning', 'information', 'success'
    private array $messages; // translation keys, e.g. ['err_email_invalid']
    private ?string $title; // translation key, null = the default title of the type ('status_...')

    public function __construct(string $type, array $messages, ?string $title = null) {
        $this->type = $type;
        $this->messages = $messages;
        $this->title = $title;
    }

    public function getType(): string {
        return $this->type;
    }

    public function getMessages(): array {
        return $this->messages;
    }

    /**
     * Renders the messages, or nothing when there are none.
     */
    public function display(): void {
        if (!empty($this->messages)) {
            render('message', [
                'type' => $this->type,
                'messages' => $this->messages,
                'title' => $this->title ?? 'status_' . $this->type,
            ]);
        }
    }
}
