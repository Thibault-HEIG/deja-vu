<?php

class ResetPasswordEmail extends Email {
    /**
     * @param User   $user       The account that asked for a new password.
     * @param string $resetToken Token of the reset link. The link itself is built here
     *                           from APP_URL, never from $_SERVER['HTTP_HOST'], which
     *                           the browser controls.
     */
    public function __construct(User $user, string $resetToken) {
        parent::__construct();
        $resetUrl = $this->appUrl . 'resetPassword.php?token=' . $resetToken;

        $this->subject = $this->t['reset_email_subject'];
        $greeting = sprintf($this->t['reset_email_greeting'], $user->getName());

        $this->htmlBody = $this->renderTemplate(
            'resetPassword',
            $this->t['reset_email_subject'],
            $this->t['reset_email_preheader'],
            ['greeting' => $greeting, 'resetUrl' => $resetUrl]
        );

        // Plain-text version for clients that do not show HTML: the link is written out
        $this->textBody = $greeting . "\n\n"
            . $this->t['reset_email_intro'] . "\n\n"
            . $resetUrl . "\n\n"
            . $this->t['reset_email_expiry'] . "\n\n"
            . $this->t['reset_email_ignore'];
    }
}
