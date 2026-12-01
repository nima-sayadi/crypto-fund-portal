<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Http\ValidationException;
use App\Support\Money;

/**
 * The investor profile questionnaire. QUESTIONS is the single definition used by
 * the profile form, the completion percentage and the admin's user page.
 */
final class ProfileService
{
    /**
     * id => [label, type, extra]. Types:
     *  - text:   free text
     *  - amount: a whole number in Toman
     *  - number: a small whole number
     *  - choice: one of the listed options
     */
    public const QUESTIONS = [
        'country'                => ['label' => 'کشور محل زندگی شما کجاست؟', 'short' => 'کشور محل زندگی', 'type' => 'text', 'placeholder' => 'کشور'],
        'city'                   => ['label' => 'شهر محل زندگی شما کجاست؟', 'short' => 'شهر محل زندگی', 'type' => 'text', 'placeholder' => 'شهر'],
        'occupation'             => ['label' => 'مشغول به چه کاری هستید؟', 'short' => 'شغل', 'type' => 'text', 'placeholder' => 'شغل'],
        'monthly_income'         => ['label' => 'درآمد ماهیانه شما چقدر است؟', 'short' => 'درآمد ماهیانه', 'type' => 'amount', 'placeholder' => '(به تومان)'],
        'dependents'             => ['label' => 'تعداد افراد تحت تکفل؟', 'short' => 'افراد تحت تکفل', 'type' => 'number', 'placeholder' => 'تعداد'],
        'total_assets'           => ['label' => 'ارزش کل دارایی شما چقدر است؟', 'short' => 'ارزش کل دارایی', 'type' => 'amount', 'placeholder' => '(به تومان)'],
        'home_value'             => ['label' => 'ارزش محل سکونت شما چقدر است؟', 'short' => 'ارزش محل سکونت', 'type' => 'amount', 'placeholder' => '(به تومان)'],
        'car_value'              => ['label' => 'ارزش اتومبیل های شما چقدر است؟', 'short' => 'ارزش اتومبیل', 'type' => 'amount', 'placeholder' => '(به تومان)'],
        'desired_monthly_income' => ['label' => 'میزان درآمد ماهیانه مورد علاقه شما چقدر است؟', 'short' => 'درآمد ماهیانه مورد علاقه', 'type' => 'amount', 'placeholder' => '(به تومان)'],
        'watch_brand'            => ['label' => 'کدام برند ساعت را ترجیح می دهید بخرید؟', 'short' => 'برند ساعت ترجیحی', 'type' => 'choice', 'options' => [
            'پتک فیلیپ', 'رولکس', 'تیسوت', 'یه برند ناشناخته ارزان ولی قشنگ',
        ]],
        'group_outing'           => ['label' => 'برای یک تفریح دسته جمعی کدام را ترجیح می دهید؟', 'short' => 'تفریح دسته جمعی', 'type' => 'choice', 'options' => [
            'قرار با دوستانتان در یک رستوران گران', 'یک رستوران یا فست فود ارزان', 'پارک یا محل تفریح عمومی', 'منزل شما یا دوستانتان (پس دادن داره ها!)',
        ]],
        'life_insurance'         => ['label' => 'نظر شما درباره بیمه عمر چیست؟', 'short' => 'درباره بیمه عمر', 'type' => 'choice', 'options' => [
            'بسیار مفید و الزامی', 'چندان علاقه ای ندارم', 'اطلاعاتی ندارم', 'اشتباه ترین تصمیم اقتصادی!',
        ]],
        'next_trip'              => ['label' => 'کدام مقصد سفر بعدی شما برای استراحت می تواند باشد؟', 'short' => 'مقصد سفر بعدی', 'type' => 'choice', 'options' => [
            'دوبی', 'تایلند', 'مالدیو', 'اروپا', 'آمریکای جنوبی', 'آفریقا', 'هیچ جا خونه آدم نمیشه',
        ]],
        'drinking_water'         => ['label' => 'در خانه برای آب آشامیدنی ترجیح می دهید:', 'short' => 'آب آشامیدنی ترجیحی', 'type' => 'choice', 'options' => [
            'بطری آب بخرید', 'دستگاه تصفیه آب بذارید', 'مگه آب لوله کشی چشه؟',
        ]],
    ];

    /** @return array<string,string> question id => answer ('' when unanswered) */
    public static function answers(array $user): array
    {
        $stored = json_decode((string) ($user['profile_answers'] ?? ''), true);
        $stored = is_array($stored) ? $stored : [];

        $answers = [];
        foreach (array_keys(self::QUESTIONS) as $id) {
            $answers[$id] = isset($stored[$id]) && is_scalar($stored[$id]) ? (string) $stored[$id] : '';
        }

        return $answers;
    }

    /** Validate and store the questionnaire and phone number. */
    public function save(array $user, array $input): void
    {
        $answers = [];
        foreach (self::QUESTIONS as $id => $question) {
            $value = trim(is_string($input[$id] ?? null) ? $input[$id] : '');
            if ($value === '') {
                $answers[$id] = '';
                continue;
            }

            $answers[$id] = match ($question['type']) {
                'amount', 'number' => self::wholeNumber($value, $question['short']),
                'choice'           => in_array($value, $question['options'], true)
                    ? $value
                    : throw new ValidationException('گزینه انتخاب شده معتبر نیست.'),
                default            => mb_substr($value, 0, 100),
            };
        }

        $phone = self::normalizePhone($input['phone'] ?? '');
        $db = Database::connection();
        if ($phone !== null && $db->value('SELECT 1 FROM users WHERE phone = ? AND id <> ?', [$phone, $user['id']])) {
            throw new ValidationException('این شماره موبایل قبلا ثبت شده است.');
        }

        $db->run(
            'UPDATE users SET phone = ?, profile_answers = ?, profile_completion = ? WHERE id = ?',
            [$phone, json_encode($answers, JSON_UNESCAPED_UNICODE), self::completion($answers), $user['id']]
        );
    }

    /** Percentage (0-100) of answered questions. */
    public static function completion(array $answers): int
    {
        $answered = count(array_filter($answers, static fn (string $a): bool => $a !== ''));

        return intdiv($answered * 100, count(self::QUESTIONS));
    }

    /** A phone number with only digits and an optional leading +, or null when empty. */
    public static function normalizePhone(mixed $phone): ?string
    {
        $phone = preg_replace('/[\s()-]/', '', is_string($phone) ? $phone : '');
        $phone = strtr($phone, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9']);
        if ($phone === '') {
            return null;
        }
        if (!preg_match('/^\+?\d{7,15}$/', $phone)) {
            throw new ValidationException('شماره موبایل وارد شده معتبر نیست.');
        }

        return $phone;
    }

    private static function wholeNumber(string $value, string $label): string
    {
        $parsed = Money::parse($value);
        if ($parsed === null || !str_ends_with($parsed, '.000000')) {
            throw new ValidationException("مقدار «{$label}» باید یک عدد صحیح باشد.");
        }

        return explode('.', $parsed)[0];
    }
}
