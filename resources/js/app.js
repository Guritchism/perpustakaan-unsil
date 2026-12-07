import './bootstrap';
import * as Turbo from '@hotwired/turbo';

// Configure Turbo progress bar delay to 0 for instant feedback
Turbo.setProgressBarDelay(0);

// Import SPA-like UX engine modules
import './nav-indicator';
import './page-transition';
import './prefetch';
import './scroll-manager';
import './intersection-reveal';
