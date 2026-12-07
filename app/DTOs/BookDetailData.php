<?php

namespace App\DTOs;

class BookDetailData
{
    public readonly int $id;
    public readonly string $title;
    public readonly ?string $coverUrl;
    public readonly array $authors;
    public readonly ?string $publisherName;
    public readonly ?string $publishYear;
    public readonly ?string $isbn;
    public readonly ?string $callNumber;
    public readonly ?string $language;
    public readonly ?string $collation;
    public readonly ?string $description;
    public readonly array $subjects;
    public readonly array $availability;
    public readonly array $attachments;
    public readonly ?string $opacDetailUrl;
    
    // Presentation helper properties
    public readonly string $authorLine;
    public readonly string $availabilityColor;
    public readonly string $availabilityLabel;

    public function __construct(array $data)
    {
        $this->id = (int) ($data['id'] ?? $data['biblio_id'] ?? 0);
        $this->title = $data['title'] ?? '';
        $this->coverUrl = self::normalizeCoverUrl($data['cover_url'] ?? null);
        
        // Normalize authors
        $authors = [];
        if (isset($data['authors']) && is_array($data['authors'])) {
            foreach ($data['authors'] as $author) {
                if (is_array($author) && isset($author['name'])) {
                    $authors[] = trim($author['name']);
                } elseif (is_string($author)) {
                    $authors[] = trim($author);
                }
            }
        }
        $this->authors = $authors;

        // Normalize publisher
        $publisher = null;
        if (isset($data['publisher'])) {
            if (is_array($data['publisher'])) {
                $publisher = $data['publisher']['name'] ?? null;
            } else {
                $publisher = $data['publisher'];
            }
        }
        $this->publisherName = $publisher;

        $this->publishYear = $data['publication_year'] ?? $data['publish_year'] ?? null;
        $this->isbn = $data['isbn'] ?? null;
        $this->callNumber = $data['call_number'] ?? null;
        $this->language = $data['language'] ?? 'Indonesia';
        $collation = $data['collation'] ?? null;
        if ($collation) {
            $collation = str_ireplace('hlm', ' hlm', $collation);
            $collation = str_ireplace('cm', ' cm', $collation);
            $collation = preg_replace('/\s+/', ' ', $collation);
            $collation = preg_replace('/\s*,\s*/', ', ', $collation);
            $collation = preg_replace('/\s*;\s*/', ' ; ', $collation);
            $collation = trim($collation);
        }
        $this->collation = $collation;
        $this->description = $data['description'] ?? null;
        
        // Normalize subjects (as array)
        $subjects = [];
        if (isset($data['subjects']) && is_array($data['subjects'])) {
            foreach ($data['subjects'] as $sub) {
                if (is_array($sub) && isset($sub['name'])) {
                    $subjects[] = trim($sub['name']);
                } elseif (is_string($sub)) {
                    $subjects[] = trim($sub);
                }
            }
        } elseif (isset($data['subject']) && is_string($data['subject']) && trim($data['subject']) !== '') {
            $subjects[] = trim($data['subject']);
        }
        
        // Clean and normalize subject names
        $this->subjects = array_map(function($sub) {
            $cleaned = trim(rtrim(trim($sub), ';,'));
            if (strtoupper($cleaned) === $cleaned) {
                $cleaned = ucwords(strtolower($cleaned));
            }
            return $cleaned;
        }, $subjects);

        // Normalize availability
        $rawAvail = $data['availability'] ?? [];
        $this->availability = [
            'total_copies' => (int) ($rawAvail['total_copies'] ?? 0),
            'available_copies' => (int) ($rawAvail['available_copies'] ?? 0),
            'available' => (bool) ($rawAvail['available'] ?? false),
        ];

        // Normalize attachments
        $this->attachments = $data['attachments'] ?? $data['documents'] ?? $data['files'] ?? [];

        // Normalize OPAC Detail URL to public production domain using the opened book's ID
        $this->opacDetailUrl = 'https://digilib.unsil.ac.id/index.php?p=show_detail&id=' . $this->id;

        // Presentation logic
        $authorString = empty($this->authors) ? 'Penulis Tidak Diketahui' : implode(', ', $this->authors);
        $this->authorLine = $authorString . ($this->publishYear ? ' - ' . $this->publishYear : '');

        $isAvailable = $this->availability['available'];
        $this->availabilityColor = $isAvailable ? 'bg-emerald-600/95' : 'bg-rose-600/95';
        $this->availabilityLabel = $isAvailable ? 'Tersedia' : 'Dipinjam';
    }

    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    /**
     * Get local cover proxy URL.
     */
    public function localCoverUrl(): string
    {
        if (empty($this->coverUrl)) {
            return asset('images/book-placeholder.png');
        }

        return route('books.cover', [
            'url' => base64_encode($this->coverUrl)
        ]);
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
