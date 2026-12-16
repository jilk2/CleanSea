<?php

use App\Mail\ClaimGuestAccount;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\AbstractMultipartPart;
use Symfony\Component\Mime\Part\AbstractPart;
use Symfony\Component\Mime\Part\TextPart;

/**
 * The HTML part of a generated email, as the mail client receives it.
 */
function sentHtmlPart(AbstractPart $part): ?TextPart
{
    if ($part instanceof TextPart && $part->getMediaSubtype() === 'html') {
        return $part;
    }

    if ($part instanceof AbstractMultipartPart) {
        foreach ($part->getParts() as $childPart) {
            if ($htmlPart = sentHtmlPart($childPart)) {
                return $htmlPart;
            }
        }
    }

    return null;
}

it('sends the CleanSea logo inside the email instead of linking to the website', function () {
    $guest = User::factory()->guest()->create();

    Mail::to($guest)->send(new ClaimGuestAccount($guest));

    /** @var Email $email */
    $email = Mail::mailer('array')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
    $logo = collect($email->getAttachments())->sole();

    expect($logo->getDisposition())->toBe('inline')
        ->and($logo->getBody())->toBe(file_get_contents(public_path('images/logo-without-name.png')))
        ->and(sentHtmlPart($email->getBody())->getBody())
        ->toContain('src="cid:'.$logo->getContentId().'"')
        ->not->toContain('images/logo-without-name.png');
});
