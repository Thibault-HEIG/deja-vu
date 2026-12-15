<?php

/**
 * Message class for errors, warning, information, and success messages.
 */

class Message {
    private string $type; // USE STRICTLY : 'error', 'warning', 'info', 'success'
    private array $messages;

    public function __construct(string $type, array $messages) {
        $this->type = $type;
        $this->messages = $messages;
    }

    public function getType(): string {
        return $this->type;
    }

    public function getMessages(): array {
        return $this->messages;
    }

    public function display(): void {
        if (!empty($this->messages)) {
            echo "<div class='" . htmlspecialchars($this->type) . "'>";
            echo "<ul>";
            foreach ($this->messages as $message) {
                echo "<li>" . htmlspecialchars($message) . "</li>";
            }
            echo "</ul></div>";
        }
    }
}
