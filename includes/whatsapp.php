<?php
/** The one place for the WhatsApp number and the message format. */

const WHATSAPP_NUMBER = '9779805677977';

function whatsapp_base(): string
{
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=';
}

function whatsapp_url(?string $service = null): string
{
    $text = 'Hello, I would like to ask about your services.' . ($service ? ' Service: ' . $service : '');
    return whatsapp_base() . rawurlencode($text);
}

/** "Chat on WhatsApp" link. Opens in a new tab. Pass a service name to put it in the message. */
function whatsapp_link(string $classes, ?string $service = null): void
{
    echo '<a href="' . htmlspecialchars(whatsapp_url($service), ENT_QUOTES) . '" target="_blank" rel="noopener noreferrer" class="' . htmlspecialchars($classes, ENT_QUOTES) . '">Chat on WhatsApp';
    icon('arrow-up-right', 'h-4 w-4');
    echo '<span class="sr-only"> (opens in a new tab)</span></a>';
}
