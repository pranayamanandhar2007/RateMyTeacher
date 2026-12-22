<?php
/**
 * Automated safety check for review submissions:
 * 1. Profanity & inappropriate words
 * 2. Personal attacks / Doxxing (emails, phone numbers)
 * 3. Excessive spam / Caps (all caps or repetitive characters)
 * 
 * Returns ['is_safe' => bool, 'reason' => string|null]
 */
function checkReviewSafety(string $reviewText): array {
    $textLower = mb_strtolower($reviewText);

    // 1. Profanity and inappropriate words blocklist
    $badWords = [
        'idiot', 'stupid', 'dumb', 'asshole', 'bastard', 'bitch', 'crap', 'shit',
        'fuck', 'piss', 'dick', 'cock', 'pussy', 'slut', 'whore', 'fag', 'retard',
        'useless', 'garbage', 'trash', 'scum', 'hate this', 'worst teacher ever'
    ];
    
    foreach ($badWords as $word) {
        // Use word boundary check or simple inclusion for exact offensive terms
        if (preg_match('/\b' . preg_quote($word, '/') . '\b/ui', $textLower)) {
            return ['is_safe' => false, 'reason' => 'Contains restricted or inappropriate language.'];
        }
    }

    // 2. Personal attacks / Doxxing (Checking for emails or phone numbers)
    // Email regex
    if (preg_match('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i', $reviewText)) {
        return ['is_safe' => false, 'reason' => 'Contains potential personal email addresses.'];
    }
    // Phone number regex (Nepali/international formats like 98XXXXXXXX or +977...)
    if (preg_match('/(\+977[- ]?)?[0-9]{10}/', $reviewText)) {
        return ['is_safe' => false, 'reason' => 'Contains potential phone numbers or sensitive personal info.'];
    }

    // 3. Excessive spam or caps check
    $trimmed = trim($reviewText);
    if (mb_strlen($trimmed) > 5) {
        // Check if more than 70% of letters are uppercase (shouting / spam)
        $letters = preg_replace('/[^[:alpha:]]/u', '', $trimmed);
        if (mb_strlen($letters) > 10) {
            $upper = preg_replace('/[^A-Z]/', '', $letters);
            if ((mb_strlen($upper) / mb_strlen($letters)) > 0.7) {
                return ['is_safe' => false, 'reason' => 'Contains excessive uppercase letters (shouting/spam).'];
            }
        }
        
        // Check for repetitive character spam (e.g. "aaaaaaa", "!!!!!!!")
        if (preg_match('/(.)\1{5,}/u', $trimmed)) {
            return ['is_safe' => false, 'reason' => 'Contains repetitive character patterns (spam).'];
        }
    }

    return ['is_safe' => true, 'reason' => null];
}
