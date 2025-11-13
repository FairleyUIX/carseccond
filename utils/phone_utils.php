<?php
/**
 * Phone Number Utility Functions
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

/**
 * Convert Indonesian phone number to international format
 * 
 * @param string $phone The phone number to convert
 * @return string The converted phone number in international format
 */
function convertToInternationalFormat($phone) {
    // Remove all non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Handle different Indonesian phone number formats
    if (preg_match('/^08/', $phone)) {
        // 08xx -> +628xx
        return '+62' . substr($phone, 1);
    } elseif (preg_match('/^628/', $phone)) {
        // 628xx -> +628xx (already has country code)
        return '+' . $phone;
    } elseif (preg_match('/^62/', $phone)) {
        // 62xx -> +62xx
        return '+' . $phone;
    } elseif (preg_match('/^8/', $phone)) {
        // 8xx -> +628xx
        return '+62' . $phone;
    } elseif (preg_match('/^0/', $phone)) {
        // 0xx -> +62xx
        return '+62' . substr($phone, 1);
    }
    
    // If no pattern matches, assume it's already in correct format or return as is
    return $phone;
}

/**
 * Generate WhatsApp link with international format
 * 
 * @param string $phone The phone number
 * @param string $message Optional message to pre-fill
 * @return string WhatsApp link
 */
function generateWhatsAppLink($phone, $message = '') {
    $internationalPhone = convertToInternationalFormat($phone);
    $encodedMessage = urlencode($message);
    
    return "https://wa.me/{$internationalPhone}" . ($message ? "?text={$encodedMessage}" : '');
}

/**
 * Format phone number for display
 * 
 * @param string $phone The phone number
 * @return string Formatted phone number
 */
function formatPhoneDisplay($phone) {
    $international = convertToInternationalFormat($phone);
    
    // Format as +62 xxx xxxx xxxx
    if (preg_match('/^\+62(\d{3})(\d{4})(\d{4})$/', $international, $matches)) {
        return "+62 {$matches[1]} {$matches[2]} {$matches[3]}";
    }
    
    return $international;
}
?>

