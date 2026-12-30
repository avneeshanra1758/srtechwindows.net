<?php
declare(strict_types=1);
$waDefault = 'Hello S.R TECH WINDOW, I would like to enquire about UPVC windows and doors.';
?>
<a href="<?= e(wa_link($waDefault)) ?>"
   class="float-whatsapp"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    <span class="float-whatsapp__label">WhatsApp</span>
</a>
