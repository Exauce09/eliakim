<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\JobPosting;
use Illuminate\Support\Str;

class MatchingService
{
    public function __construct(
        private CvTextExtractor $cvTextExtractor,
    ) {}

    /** @var list<string> */
    private array $stopWords = [
        'a', 'au', 'aux', 'avec', 'ce', 'ces', 'dans', 'de', 'des', 'du', 'en', 'et', 'est',
        'il', 'je', 'la', 'le', 'les', 'leur', 'lui', 'ma', 'mais', 'me', 'même', 'mes',
        'moi', 'mon', 'ne', 'nos', 'notre', 'nous', 'on', 'ou', 'par', 'pas', 'pour', 'qu',
        'que', 'qui', 'sa', 'se', 'ses', 'son', 'sur', 'ta', 'te', 'tes', 'toi', 'ton',
        'tu', 'un', 'une', 'vos', 'votre', 'vous', 'y', 'être', 'avoir', 'faire', 'plus',
        'tout', 'tous', 'toute', 'toutes', 'cette', 'cet', 'comme', 'aussi', 'très', 'bien',
        'être', 'sont', 'été', 'être', 'the', 'and', 'for', 'with', 'you', 'your', 'our',
        'will', 'can', 'from', 'this', 'that', 'are', 'was', 'were', 'have', 'has', 'had',
        'not', 'but', 'they', 'their', 'been', 'an', 'of', 'to', 'in', 'on', 'at', 'by',
        'ans', 'expérience', 'experience', 'poste', 'équipe', 'equipe', 'mission', 'missions',
        'profil', 'recherché', 'recherche', 'rejoindre', 'nous', 'votre',
    ];

    /**
     * @return array{
     *     score: int,
     *     matched: list<string>,
     *     missing: list<string>,
     *     computed_at: string,
     *     cv_parsed: bool,
     *     cv_source: string|null,
     *     cv_chars: int
     * }
     */
    public function score(
        JobPosting $job,
        Candidate $candidate,
        ?string $coverLetter = null,
        ?string $cvText = null,
        bool $cvParsed = false,
        ?string $cvSource = null,
    ): array {
        $jobTokens = $this->jobKeywords($job);
        $candidateTokens = $this->tokenize(implode(' ', array_filter([
            $candidate->skills,
            $coverLetter,
            $cvText,
        ])));

        $cvChars = $cvText !== null ? mb_strlen($cvText) : 0;

        if ($jobTokens === []) {
            return [
                'score' => 0,
                'matched' => [],
                'missing' => [],
                'computed_at' => now()->toIso8601String(),
                'cv_parsed' => $cvParsed,
                'cv_source' => $cvSource,
                'cv_chars' => $cvChars,
            ];
        }

        $matched = [];
        $missing = [];

        foreach ($jobTokens as $token) {
            if (in_array($token, $candidateTokens, true) || $this->partialMatch($token, $candidateTokens)) {
                $matched[] = $token;
            } else {
                $missing[] = $token;
            }
        }

        $score = (int) round((count($matched) / count($jobTokens)) * 100);

        return [
            'score' => min(100, max(0, $score)),
            'matched' => array_values(array_unique($matched)),
            'missing' => array_values(array_unique(array_slice($missing, 0, 12))),
            'computed_at' => now()->toIso8601String(),
            'cv_parsed' => $cvParsed,
            'cv_source' => $cvSource,
            'cv_chars' => $cvChars,
        ];
    }

    public function applyToApplication(Application $application): Application
    {
        if (! config('eliakim.matching.enabled', true)) {
            return $application;
        }

        $application->loadMissing(['candidate.cvs', 'jobPosting']);

        $cvText = '';
        $cvParsed = false;
        $cvSource = null;

        $cv = $application->candidate->cvs()
            ->where('is_archived', false)
            ->latest('id')
            ->first();

        if ($cv) {
            $extracted = $this->cvTextExtractor->extractFromCv($cv);
            $cvText = $extracted['text'];
            $cvParsed = $extracted['parsed'];
            $cvSource = $extracted['source'];
        }

        $result = $this->score(
            $application->jobPosting,
            $application->candidate,
            $application->cover_letter,
            $cvText !== '' ? $cvText : null,
            $cvParsed,
            $cvSource,
        );

        $application->update([
            'match_score' => $result['score'],
            'match_details' => [
                'matched' => $result['matched'],
                'missing' => $result['missing'],
                'computed_at' => $result['computed_at'],
                'cv_parsed' => $result['cv_parsed'],
                'cv_source' => $result['cv_source'],
                'cv_chars' => $result['cv_chars'],
            ],
        ]);

        return $application->fresh();
    }

    /**
     * Prefer required_skills when set; otherwise derive from title/dept/description.
     *
     * @return list<string>
     */
    public function jobKeywords(JobPosting $job): array
    {
        if (filled($job->required_skills)) {
            return $this->tokenizeSkillsList($job->required_skills);
        }

        $tokens = $this->tokenize(implode(' ', array_filter([
            $job->title,
            $job->department,
            $job->description,
        ])));

        // Keep distinctive tokens (length >= 3), cap list for stable scoring
        return array_values(array_slice(array_unique($tokens), 0, 20));
    }

    /**
     * @return list<string>
     */
    private function tokenizeSkillsList(string $skills): array
    {
        $parts = preg_split('/[,;\/|]+/', $skills) ?: [];
        $tokens = [];

        foreach ($parts as $part) {
            $normalized = $this->normalize($part);
            if ($normalized === '' || mb_strlen($normalized) < 2) {
                continue;
            }
            // Keep multi-word skill as one token + individual words >= 3
            $tokens[] = $normalized;
            foreach ($this->tokenize($part) as $t) {
                $tokens[] = $t;
            }
        }

        return array_values(array_unique($tokens));
    }

    /**
     * @return list<string>
     */
    private function tokenize(string $text): array
    {
        $normalized = $this->normalize($text);
        if ($normalized === '') {
            return [];
        }

        $parts = preg_split('/[^a-z0-9+#.\-]+/u', $normalized) ?: [];
        $tokens = [];

        foreach ($parts as $part) {
            $part = trim($part, '.-');
            if ($part === '' || mb_strlen($part) < 3) {
                continue;
            }
            if (in_array($part, $this->stopWords, true)) {
                continue;
            }
            if (ctype_digit($part)) {
                continue;
            }
            $tokens[] = $part;
        }

        return array_values(array_unique($tokens));
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower(trim($text));
        $text = Str::ascii($text);

        return $text;
    }

    /**
     * @param  list<string>  $haystack
     */
    private function partialMatch(string $needle, array $haystack): bool
    {
        foreach ($haystack as $token) {
            if (str_contains($token, $needle) || str_contains($needle, $token)) {
                return true;
            }
        }

        return false;
    }
}
