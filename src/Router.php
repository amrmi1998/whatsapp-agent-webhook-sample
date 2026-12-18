<?php
declare(strict_types=1);

/** Keyword intent router (Arabic + English). Sample replies only. */
final class Router
{
    public static function reply(string $text): string
    {
        $t = mb_strtolower(trim($text));

        $has = fn(array $words): bool =>
            (bool) array_filter($words, fn($w) => str_contains($t, $w));

        if ($has(['السلام', 'مرحبا', 'اهلا', 'أهلا', 'hello', 'hi'])) {
            return "أهلاً بحضرتك في Nexa Digital 👋\n"
                 . "اكتب «الأسعار» لمعرفة الباقات، أو «أعمالنا» لمشاهدة نماذج، "
                 . "أو اكتب سؤالك وسيرد عليك فريقنا.";
        }
        if ($has(['سعر', 'أسعار', 'الاسعار', 'باقة', 'price', 'pricing', 'cost'])) {
            return "يسعدنا خدمة حضرتك. أخبرنا بما تحتاجه (متجر إلكتروني، موقع، إعلانات) "
                 . "وسنرسل لك التفاصيل والسعر المناسب.";
        }
        if ($has(['أعمال', 'اعمال', 'نماذج', 'portfolio', 'work'])) {
            return "يمكنك مشاهدة أعمالنا من موقعنا: https://nexadigital.agency";
        }
        // Unknown intent -> polite human handoff instead of guessing.
        return "شكرًا لرسالتك، تم استلامها وسيتواصل معك فريقنا قريبًا.";
    }
}
