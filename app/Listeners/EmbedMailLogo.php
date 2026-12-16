<?php

namespace App\Listeners;

use Illuminate\Mail\Events\MessageSending;

/**
 * Sends the CleanSea logo inside every email that shows it, instead of linking to it.
 * A linked logo only loads when the mail client can reach APP_URL, which fails for a local or private domain.
 */
class EmbedMailLogo
{
    /**
     * The name the mail header refers to as src="cid:cleansea-logo".
     */
    public const string CONTENT_NAME = 'cleansea-logo';

    public const string LOGO_PATH = 'images/logo-without-name.png';

    public function handle(MessageSending $event): void
    {
        $htmlBody = $event->message->getHtmlBody();

        if (! is_string($htmlBody) || ! str_contains($htmlBody, 'cid:'.self::CONTENT_NAME)) {
            return;
        }

        $event->message->embedFromPath(public_path(self::LOGO_PATH), self::CONTENT_NAME, 'image/png');
    }
}
