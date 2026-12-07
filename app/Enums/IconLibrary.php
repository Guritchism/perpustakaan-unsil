<?php

namespace App\Enums;

enum IconLibrary: string
{
    case BOOK_OPEN = 'book-open';
    case ACADEMIC_CAP = 'academic-cap';
    case ARCHIVE_BOX = 'archive-box';
    case BUILDING_LIBRARY = 'building-library';
    case USERS = 'users';
    case USER_GROUP = 'user-group';
    case NEWSPAPER = 'newspaper';
    case CALENDAR_DAYS = 'calendar-days';
    case CLOCK = 'clock';
    case GLOBE_ALT = 'globe-alt';
    case COMPUTER_DESKTOP = 'computer-desktop';
    case MAGNIFYING_GLASS = 'magnifying-glass';
    case FOLDER = 'folder';
    case DOCUMENT_TEXT = 'document-text';
    case ARROW_DOWN_TRAY = 'arrow-down-tray';
    case LINK = 'link';
    case CHAT_BUBBLE_LEFT_RIGHT = 'chat-bubble-left-right';
    case INFORMATION_CIRCLE = 'information-circle';
    case QUESTION_MARK_CIRCLE = 'question-mark-circle';
    case SPARKLES = 'sparkles';
    case PHONE = 'phone';
    case ENVELOPE = 'envelope';
    case MAP_PIN = 'map-pin';
    case MICROPHONE = 'microphone';
    case PLAY_CIRCLE = 'play-circle';
    case VIDEO_CAMERA = 'video-camera';

    /**
     * Mendapatkan kategori/grup untuk icon.
     */
    public function getCategory(): string
    {
        return match ($this) {
            self::BOOK_OPEN,
            self::ARCHIVE_BOX,
            self::BUILDING_LIBRARY,
            self::FOLDER,
            self::DOCUMENT_TEXT => 'Library',

            self::ACADEMIC_CAP,
            self::NEWSPAPER => 'Academic',

            self::USERS,
            self::USER_GROUP => 'People',

            self::CALENDAR_DAYS,
            self::CLOCK => 'Event',

            self::MICROPHONE,
            self::PLAY_CIRCLE,
            self::VIDEO_CAMERA => 'Media',

            self::COMPUTER_DESKTOP,
            self::GLOBE_ALT,
            self::MAGNIFYING_GLASS,
            self::ARROW_DOWN_TRAY => 'Digital',

            self::PHONE,
            self::ENVELOPE,
            self::MAP_PIN,
            self::CHAT_BUBBLE_LEFT_RIGHT => 'Contact',

            self::INFORMATION_CIRCLE,
            self::QUESTION_MARK_CIRCLE,
            self::SPARKLES,
            self::LINK => 'General',
        };
    }

    /**
     * Mendapatkan label human-readable untuk Filament select.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::BOOK_OPEN => 'Buku Terbuka (Book Open)',
            self::ACADEMIC_CAP => 'Topi Toga (Academic Cap)',
            self::ARCHIVE_BOX => 'Kotak Arsip (Archive Box)',
            self::BUILDING_LIBRARY => 'Gedung Perpustakaan (Building Library)',
            self::USERS => 'Pengguna (Users)',
            self::USER_GROUP => 'Grup Pengguna (User Group)',
            self::NEWSPAPER => 'Koran / Berita (Newspaper)',
            self::CALENDAR_DAYS => 'Kalender (Calendar Days)',
            self::CLOCK => 'Jam / Waktu (Clock)',
            self::GLOBE_ALT => 'Bola Dunia / Web (Globe Alt)',
            self::COMPUTER_DESKTOP => 'Komputer (Computer Desktop)',
            self::MAGNIFYING_GLASS => 'Pencarian (Magnifying Glass)',
            self::FOLDER => 'Folder (Folder)',
            self::DOCUMENT_TEXT => 'Dokumen / Teks (Document Text)',
            self::ARROW_DOWN_TRAY => 'Unduhan (Arrow Down Tray)',
            self::LINK => 'Tautan / Link (Link)',
            self::CHAT_BUBBLE_LEFT_RIGHT => 'Percakapan (Chat Bubble)',
            self::INFORMATION_CIRCLE => 'Informasi (Information Circle)',
            self::QUESTION_MARK_CIRCLE => 'Bantuan (Question Mark Circle)',
            self::SPARKLES => 'Rekomendasi / Sparkles (Sparkles)',
            self::PHONE => 'Telepon (Phone)',
            self::ENVELOPE => 'Surel / Email (Envelope)',
            self::MAP_PIN => 'Lokasi / Peta (Map Pin)',
            self::MICROPHONE => 'Suara / Podcast (Microphone)',
            self::PLAY_CIRCLE => 'Putar Video / Audio (Play Circle)',
            self::VIDEO_CAMERA => 'Kamera Video (Video Camera)',
        };
    }

    /**
     * Mendapatkan inner path SVG dari Heroicons v2 Outline.
     */
    public function getSvgPath(): string
    {
        return match ($this) {
            self::BOOK_OPEN => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />',
            self::ACADEMIC_CAP => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84a50.58 50.58 0 00-2.658.813m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5Zm0 0v-3.675A57.778 57.778 0 0012 15.75a57.778 57.778 0 005.25-4.425V15" />',
            self::ARCHIVE_BOX => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />',
            self::BUILDING_LIBRARY => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21V10.5m.5 10.5h4a.5.5 0 0 0 .5-.5V10.5m-9 10.5h4a.5.5 0 0 1 .5-.5V10.5m-6 10.5h18M3 10.5h18M12 3L3 10.5M12 3l9 7.5M12 3v7.5" />',
            self::USERS => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0z" />',
            self::USER_GROUP => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.771m.038 3.193a5.971 5.971 0 00-.941 3.197m0 0c0-.225-.012-.447-.037-.666A9.094 9.094 0 003 18.379a3 3 0 013-3c.645 0 1.248.203 1.741.547M12 10.5a3 3 0 100-6 3 3 0 000 6zm7.5-1.5a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5zm-15 0a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" />',
            self::NEWSPAPER => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3z" />',
            self::CALENDAR_DAYS => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />',
            self::CLOCK => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />',
            self::GLOBE_ALT => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253" />',
            self::COMPUTER_DESKTOP => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25M19.5 5.25l-1.5-1.5H6l-1.5 1.5m15 0h-15" />',
            self::MAGNIFYING_GLASS => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />',
            self::FOLDER => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.6-3.67L12 7.5H4.5A2.25 2.25 0 002.25 9.75v10.5A2.25 2.25 0 004.5 22.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-9a2.25 2.25 0 00-1.9 1L6.75 8.25" />',
            self::DOCUMENT_TEXT => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />',
            self::ARROW_DOWN_TRAY => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />',
            self::LINK => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />',
            self::CHAT_BUBBLE_LEFT_RIGHT => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />',
            self::INFORMATION_CIRCLE => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.028M12 20.25a8.25 8.25 0 110-16.5 8.25 8.25 0 010 16.5zm0-11.25a.75.75 0 110-1.5.75.75 0 010 1.5z" />',
            self::QUESTION_MARK_CIRCLE => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />',
            self::SPARKLES => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l-.813-5.096L3 15.091l5.096-.813L9 9l.813 5.096L15 15.091l-5.096.813zM18.281 9l-.531 3-.531-3L14.22 8.469l3-1.062.531-3 .531 3 3 1.062-3 1.062z" />',
            self::PHONE => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-1.514 2.018a14.996 14.996 0 01-6.845-6.845l2.018-1.514c.362-.272.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />',
            self::ENVELOPE => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />',
            self::MAP_PIN => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />',
            self::MICROPHONE => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />',
            self::PLAY_CIRCLE => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" />',
            self::VIDEO_CAMERA => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9a2.25 2.25 0 00-2.25 7.5v9a2.25 2.25 0 002.25 2.25z" />',
        };
    }

    /**
     * Mendapatkan opsi data untuk Filament Select component.
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->getLabel();
        }
        return $options;
    }
}
