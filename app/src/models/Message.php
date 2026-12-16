<?php

/**
 * Message class for errors, warning, information, and success messages.
 */

class Message {
    private string $type; // USE STRICTLY : 'error', 'warning', 'information', 'success'
    private array $messages;
    private ?string $title; // null = the default title of the type ($t['status_...'])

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
     * Prints the messages as a Figma "status-message" (.dv-status-message in components.css):
     * a round icon badge, a translated title ($t['status_...']) and the list of messages.
     */
    public function display(): void {
        global $t;

        if (!empty($this->messages)) {
            $style = $this->type;

            // Icon of each style (files in app/public/img/icons/)
            $icons = ['error' => 'close', 'success' => 'check', 'warning' => 'warning', 'information' => 'information'];
            $title = $this->title ?? ($t['status_' . $style] ?? '');

            // role="alert" makes screen readers read errors right away
            $role = $style === 'error' ? 'alert' : 'status';

            echo "<div class='dv-status-message " . htmlspecialchars($style) . "' role='" . $role . "'>";

            echo "<span class='dv-status-message-badge'>";
            // renderIcon() comes from app/src/renderer.php (loaded by the pages)
            if (function_exists('renderIcon') && isset($icons[$style])) {
                echo renderIcon($icons[$style]);
            }
            echo "</span>";

            echo "<div class='dv-status-message-copy'>";
            if ($title !== '') {
                echo "<p class='dv-status-message-title'>" . htmlspecialchars($title) . "</p>";
            }
            echo "<ul>";
            foreach ($this->messages as $message) {
                echo "<li>" . htmlspecialchars($message) . "</li>";
            }
            echo "</ul></div></div>";
        }
    }
}
