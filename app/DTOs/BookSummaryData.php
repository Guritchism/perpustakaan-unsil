<?php

namespace App\DTOs;

class BookSummaryData
{
    public readonly string $authorLine;
    public readonly string $badgeLabel;
    public readonly string $availabilityBadgeColor;
    public readonly string $availabilityBadge;
    public readonly string $detailUrl;

    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $cover_url,
        public readonly array $authors,
        public readonly ?string $publisher,
        public readonly ?string $publication_year,
        public readonly array $availability,
        public readonly ?string $subject = null,
        public readonly ?string $classification = null,
    ) {
        // Compute authorLine: e.g. "Author 1, Author 2 - 2025" or just authors list
        $authorsString = implode(', ', $this->authors);
        $this->authorLine = $authorsString . ($this->publication_year ? ' - ' . $this->publication_year : '');

        // Compute badgeLabel: prioritize subject, then classification, then 'Tanpa Subjek'
        $this->badgeLabel = $this->subject ?? $this->classification ?? 'Tanpa Subjek';

        // Compute availabilityBadgeColor
        $isAvailable = (bool) ($this->availability['available'] ?? false);
        $this->availabilityBadgeColor = $isAvailable ? 'bg-emerald-600/95' : 'bg-rose-600/95';

        // Compute availabilityBadge
        $this->availabilityBadge = $isAvailable ? 'Tersedia' : 'Dipinjam';

        // Compute detailUrl: e.g. "/books/123"
        $this->detailUrl = url('/books/' . $this->id);
    }

    /**
     * Map raw array response from SLiMS API to BookSummaryData DTO.
     */
    public static function fromArray(array $data): self
    {
        // Normalize authors to always be a list of strings
        $authors = [];
        if (isset($data['authors']) && is_array($data['authors'])) {
            foreach ($data['authors'] as $author) {
                if (is_array($author) && isset($author['name'])) {
                    $authors[] = $author['name'];
                } elseif (is_string($author)) {
                    $authors[] = $author;
                }
            }
        }

        // Normalize publisher to always be a string
        $publisher = null;
        if (isset($data['publisher'])) {
            if (is_array($data['publisher'])) {
                $publisher = $data['publisher']['name'] ?? null;
            } else {
                $publisher = $data['publisher'];
            }
        }

        // Normalize availability structure
        $availability = [
            'total_copies' => (int) ($data['availability']['total_copies'] ?? 0),
            'available_copies' => (int) ($data['availability']['available_copies'] ?? 0),
            'available' => (bool) ($data['availability']['available'] ?? false),
        ];

        // Normalisasi & pembersihan subject
        $subject = null;
        if (isset($data['subject']) && is_string($data['subject']) && trim($data['subject']) !== '') {
            $subject = trim($data['subject']);
        } elseif (isset($data['subjects']) && is_array($data['subjects']) && !empty($data['subjects'])) {
            $firstSubject = reset($data['subjects']);
            if (is_array($firstSubject) && isset($firstSubject['name'])) {
                $subject = trim($firstSubject['name']);
            } elseif (is_string($firstSubject)) {
                $subject = trim($firstSubject);
            }
        }

        if ($subject !== null) {
            // Trim whitespace and remove trailing semicolon/comma delimiters
            $subject = trim(rtrim(trim($subject), ';,'));
            
            // Capitalization normalization: if ALL CAPS, convert to Title Case
            if (strtoupper($subject) === $subject) {
                $subject = ucwords(strtolower($subject));
            }
            
            // Limit character length to 30
            if (mb_strlen($subject) > 30) {
                $subject = mb_substr($subject, 0, 27) . '...';
            }
        }

        // Normalisasi klasifikasi agar mengabaikan nilai tidak bermakna
        $classification = null;
        if (isset($data['classification']) && is_string($data['classification']) && trim($data['classification']) !== '') {
            $classClean = trim($data['classification']);
            $classUpper = strtoupper($classClean);
            if ($classUpper !== 'NONE' && $classUpper !== '000' && $classUpper !== 'GENERAL WORKS') {
                $classification = $classClean;
            }
        }

        return new self(
            id: (int) ($data['id'] ?? $data['biblio_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            cover_url: self::normalizeCoverUrl($data['cover_url'] ?? null),
            authors: $authors,
            publisher: $publisher,
            publication_year: isset($data['publication_year']) ? (string) $data['publication_year'] : (isset($data['publish_year']) ? (string) $data['publish_year'] : null),
            availability: $availability,
            subject: $subject,
            classification: $classification,
        );
    }

    /**
     * Get the local proxy cover URL for the book.
     */
    public function localCoverUrl(): string
    {
        if (empty($this->cover_url)) {
            return asset('images/book-placeholder.png');
        }
        return route('books.cover', ['url' => base64_encode($this->cover_url)]);
    }

    /**
     * Normalize cover URL to ensure it is always an absolute URL on digilib.unsil.ac.id
     */
    public static function normalizeCoverUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);
        // Replace raw spaces with %20
        $url = str_replace(' ', '%20', $url);

        if (preg_match('/^https?:\/\//i', $url)) {
            $parsed = parse_url($url);
            $host = $parsed['host'] ?? '';
            $path = $parsed['path'] ?? '';
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            
            if (in_array($host, ['digilib.unsil.ac.id', '103.123.236.6'], true)) {
                return $url;
            }
            
            if (str_starts_with(ltrim($path, '/'), 'images/docs/')) {
                return 'https://digilib.unsil.ac.id/' . ltrim($path, '/') . $query;
            }
            return 'https://digilib.unsil.ac.id/images/docs/' . ltrim($path, '/') . $query;
        }

        if (str_starts_with(ltrim($url, '/'), 'images/docs/')) {
            return 'https://digilib.unsil.ac.id/' . ltrim($url, '/');
        }

        return 'https://digilib.unsil.ac.id/images/docs/' . ltrim($url, '/');
    }
}
