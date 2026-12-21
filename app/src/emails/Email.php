<?php
require_once __DIR__ . '/../i18n/translationsLoader.php';

/**
 * Base class of every email.
 *
 * It does the work all emails share: load the translations, know the public URL
 * of the app and turn a template into HTML. A child class (WelcomeEmail,
 * ResetPasswordEmail) calls parent::__construct() first, then only fills
 * $subject, $htmlBody and $textBody with its own content.
 */
abstract class Email {
    protected string $subject;
    protected string $htmlBody;
    protected string $textBody;

    // Shared by the child classes and their templates
    protected array $t;
    protected string $appUrl;

    public function __construct() {
        // Same language as the page that sends the email (cookie or ?lang=)
        $this->t = setAndGetTranslations();
        if (getenv('APP_ENV') === 'dev') {
            $this->appUrl = getenv('APP_URL') ?: 'http://localhost:8080/app/public/';
        } else {
            $this->appUrl = getenv('APP_URL') ?: 'https://deja-vu.nouveau-souffle.ch/';
        }

        $this->subject = '';
        $this->htmlBody = '';
        $this->textBody = '';
    }

    protected function renderTemplate(string $template, string $title, string $preheader, array $data = []): string {
        $t = $this->t;
        $appUrl = $this->appUrl;

        // Same idea as render() in renderer.php: each key of $data becomes a variable
        // of the template. EXTR_SKIP keeps $t, $appUrl, $title... from being overwritten.
        extract($data, EXTR_SKIP);

        // The template echoes its HTML: ob_start() catches that output in a buffer
        // instead of sending it to the browser, and ob_get_clean() returns it as a string.
        ob_start();
        include __DIR__ . '/templates/' . $template . '.php';
        return ob_get_clean();
    }

    public function getSubject(): string {
        return $this->subject;
    }

    public function getHtmlBody(): string {
        return $this->htmlBody;
    }

    public function getTextBody(): string {
        return $this->textBody;
    }
}
