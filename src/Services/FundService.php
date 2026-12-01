<?php

declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Http\HttpException;
use App\Http\ValidationException;
use App\Support\Money;
use DateTimeImmutable;
use DateTimeZone;

/** Funds, their NAV history and return figures. */
final class FundService
{
    /** Return periods shown on fund pages: label => DateTime modifier. */
    public const RETURN_PERIODS = [
        'بازده از دیروز'     => '-1 day',
        'بازده هفته گذشته'   => '-7 days',
        'بازده ماه گذشته'    => '-1 month',
        'بازده سه ماه گذشته' => '-3 months',
        'بازده شش ماه گذشته' => '-6 months',
        'بازده سال گذشته'    => '-1 year',
    ];

    private Database $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /** @return list<array> all funds in display order */
    public function all(): array
    {
        return $this->db->all('SELECT * FROM funds ORDER BY sort_order, id');
    }

    /** @return array<int,array> funds keyed by id */
    public function allById(): array
    {
        return array_column($this->all(), null, 'id');
    }

    public function find(int $id): ?array
    {
        return $this->db->first('SELECT * FROM funds WHERE id = ?', [$id]);
    }

    public function findOrFail(int $id): array
    {
        return $this->find($id) ?? throw new HttpException(404);
    }

    /** Whether investors can currently place buy orders in this fund. */
    public static function acceptsOrders(array $fund): bool
    {
        return $fund['current_nav'] !== null && !empty($fund['deposit_address']) && !empty($fund['deposit_network']);
    }

    /** @return list<array{0:string,1:string}> [nav_date, nav] oldest first */
    public function navHistory(int $fundId): array
    {
        return array_map(
            static fn (array $row): array => [$row['nav_date'], $row['nav']],
            $this->db->all('SELECT nav_date, nav FROM nav_history WHERE fund_id = ? ORDER BY nav_date', [$fundId])
        );
    }

    /**
     * Percentage return of the current NAV against the NAV recorded on (or most
     * recently before) each period's start date. A period is null when the fund
     * has no NAV that old.
     *
     * @return array<string, ?string> label => percentage with 2 decimals
     */
    public function returns(array $fund): array
    {
        $today = new DateTimeImmutable(today_local(), new DateTimeZone((string) config('timezone')));
        $results = [];

        foreach (self::RETURN_PERIODS as $label => $modifier) {
            $results[$label] = null;
            if ($fund['current_nav'] === null) {
                continue;
            }

            $previous = $this->db->value(
                'SELECT nav FROM nav_history WHERE fund_id = ? AND nav_date <= ? ORDER BY nav_date DESC LIMIT 1',
                [$fund['id'], $today->modify($modifier)->format('Y-m-d')]
            );

            if ($previous !== null) {
                $results[$label] = Money::percentChange($fund['current_nav'], (string) $previous);
            }
        }

        return $results;
    }

    /** @return array<int, ?string> fund id => NAV recorded on $date (null when none) */
    public function navsOn(string $date): array
    {
        $rows = $this->db->all('SELECT fund_id, nav FROM nav_history WHERE nav_date = ?', [$date]);
        $navs = array_fill_keys(array_column($this->all(), 'id'), null);
        foreach ($rows as $row) {
            $navs[(int) $row['fund_id']] = $row['nav'];
        }

        return $navs;
    }

    /** NAV recorded on the latest date strictly before $date, or null. */
    public function previousNav(int $fundId, string $date): ?array
    {
        return $this->db->first(
            'SELECT nav_date, nav FROM nav_history WHERE fund_id = ? AND nav_date < ? ORDER BY nav_date DESC LIMIT 1',
            [$fundId, $date]
        );
    }

    /**
     * Record (or correct) a fund's NAV for a date, then refresh the fund's current
     * NAV from its most recent history entry.
     */
    public function saveNav(int $fundId, string $date, string $nav): void
    {
        if ($date > today_local()) {
            throw new ValidationException('ثبت قیمت برای تاریخ آینده مجاز نیست.');
        }
        if (Money::compare($nav, '0') <= 0) {
            throw new ValidationException('قیمت NAV باید بزرگتر از صفر باشد.');
        }

        $this->db->transaction(function (Database $db) use ($fundId, $date, $nav): void {
            $db->run(
                'INSERT INTO nav_history (fund_id, nav_date, nav, updated_at) VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE nav = VALUES(nav), updated_at = VALUES(updated_at)',
                [$fundId, $date, $nav, now_utc()]
            );
            $db->run(
                'UPDATE funds SET current_nav = (
                    SELECT nav FROM nav_history WHERE fund_id = ? ORDER BY nav_date DESC LIMIT 1
                 ) WHERE id = ?',
                [$fundId, $fundId]
            );
        });
    }

    public function updateSettings(int $fundId, array $settings): void
    {
        $this->db->run(
            'UPDATE funds SET name = ?, description = ?, redemption_fee = ?, deposit_address = ?, deposit_network = ?
             WHERE id = ?',
            [
                $settings['name'],
                $settings['description'],
                $settings['redemption_fee'],
                $settings['deposit_address'],
                $settings['deposit_network'],
                $fundId,
            ]
        );
    }
}
