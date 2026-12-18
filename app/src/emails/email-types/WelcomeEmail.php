<?php

class WelcomeEmail extends Email {

    public function __construct(User $user) {
        parent::__construct();

        $this->subject = sprintf($this->t['welcome_email_subject'], $user->getName());
        $title = sprintf($this->t['welcome_email_title'], $user->getName());
        $ctaUrl = $this->appUrl . 'addItem.php';

        $this->htmlBody = $this->renderTemplate(
            'welcome',
            $title,
            $this->t['welcome_email_preheader'],
            ['ctaUrl' => $ctaUrl]
        );

        // Plain-text version for clients that do not show HTML: same content,
        // with the steps numbered by hand and the button replaced by its link
        $steps = '';
        foreach ($this->t['welcome_email_steps'] as $index => $step) {
            $steps .= ($index + 1) . '. ' . $step['title'] . ': ' . $step['text'] . "\n";
        }

        $this->textBody = $title . "\n\n"
            . $this->t['welcome_email_intro'] . "\n\n"
            . $steps . "\n"
            . $this->t['welcome_email_button'] . ': ' . $ctaUrl . "\n\n"
            . $this->t['welcome_email_signoff'] . "\n"
            . $this->t['welcome_email_signature'];
    }
}
