<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A frequently asked question with its answer, managed by administrators.
 *
 * @property string $topic One of the keys of Faq::TOPICS.
 */
#[Fillable(['topic', 'question', 'answer'])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use Archivable, HasFactory;

    public const string TOPIC_ABOUT = 'about';

    public const string TOPIC_DONATIONS = 'donations';

    public const string TOPIC_ACCOUNT = 'account';

    /**
     * The topics of the FAQ page, in the order the page shows them, with their headings.
     *
     * @var array<string, string>
     */
    public const array TOPICS = [
        self::TOPIC_ABOUT => 'About CleanSea',
        self::TOPIC_DONATIONS => 'Donations',
        self::TOPIC_ACCOUNT => 'Account',
    ];

    /**
     * The heading of the topic this question is listed under.
     */
    public function topicLabel(): string
    {
        return self::TOPICS[$this->topic] ?? $this->topic;
    }
}
