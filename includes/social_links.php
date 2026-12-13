<?php
$siteShareUrl = rawurlencode('https://tecgloballtd.dtecsoftwaresolutions.com/');
$socialWhatsappNumber = preg_replace('/\D+/', '', setting($pdo, 'phone', '+250 788 618 335'));
$socialWhatsappMessage = rawurlencode('Hello Tec-Global, I would like to enquire about your services.');
?>
<div class="social-links">
  <a class="social-link" href="https://www.facebook.com/sharer/sharer.php?u=<?= e($siteShareUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share Tec-Global on Facebook" title="Share on Facebook">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.8c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.7-4.5 4.7V10H6.8v3h2.8v8z"></path></svg>
  </a>
  <a class="social-link" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e($siteShareUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share Tec-Global on LinkedIn" title="Share on LinkedIn">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.2 8.6a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6ZM3.7 10h3v10h-3zm5 0h2.9v1.4h.1c.4-.8 1.4-1.7 3-1.7 3.2 0 3.8 2.1 3.8 4.8V20h-3v-4.9c0-1.2 0-2.7-1.7-2.7s-2 1.3-2 2.6V20h-3z"></path></svg>
  </a>
  <a class="social-link" href="https://wa.me/<?= e($socialWhatsappNumber) ?>?text=<?= e($socialWhatsappMessage) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with Tec-Global on WhatsApp" title="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.1 11.7a8.1 8.1 0 0 1-12 7.1L3 20l1.3-4.9a8.1 8.1 0 1 1 15.8-3.4Z"></path><path d="M8.2 7.9c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4-.1.6l-.6.7c-.2.2-.2.4-.1.6.5.9 1.2 1.6 2.1 2.1.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.7-.1l1.6.8c.3.1.4.3.4.5 0 .3-.2 1.1-.7 1.5-.5.5-1.2.7-1.9.5-1.1-.2-2.5-.8-3.8-2-1.2-1.1-2-2.5-2.2-3.5-.3-1 .2-1.9.6-2.4Z"></path></svg>
  </a>
</div>
