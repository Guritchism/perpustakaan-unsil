<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default News Thumbnail
    |--------------------------------------------------------------------------
    |
    | Path to the default thumbnail image used when a news article does not
    | have a dedicated cover upload.
    |
    */
    'default_thumbnail' => 'assets/images/news/default_news.jpg',

    /*
    |--------------------------------------------------------------------------
    | Homepage News Limits
    |--------------------------------------------------------------------------
    |
    | Maximum number of news articles shown on the homepage grid.
    |
    */
    'homepage_limit' => 6,

    /*
    |--------------------------------------------------------------------------
    | Maximum Pinned Articles
    |--------------------------------------------------------------------------
    |
    | Maximum number of articles that can be pinned to the homepage.
    |
    */
    'max_pinned_limit' => 3,

    /*
    |--------------------------------------------------------------------------
    | News Attachment Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for news document uploads (max size in KB, allowed MIMEs).
    |
    */
    'max_attachment_size' => 20480, // 20 MB
    'allowed_attachment_mimes' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip',

    /*
    |--------------------------------------------------------------------------
    | Reading Time Calculation
    |--------------------------------------------------------------------------
    |
    | Average words read per minute used to estimate news reading time.
    |
    */
    'words_per_minute' => 200,
];
