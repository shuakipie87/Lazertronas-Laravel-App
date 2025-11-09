<?php

namespace Tests\Unit;

use App\Discount;
use App\DiscountHelper;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DiscountTest extends TestCase
{
    use RefreshDatabase;
    /**
     * @test
     *
     * @param $code
     * @param $status
     * @param $active_from
     * @param $active_to
     * @param $count_now
     * @param $weekdays
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider checkDiscountCodeProvider
     */
    public function checkDiscountCode($code, $status, $active_from, $active_to, $count_now, $weekdays, $expected)
    {
        $discount = factory(Discount::class)->create([
            'code' => 'code', 'weekdays' => $weekdays, 'count_max' => 1, 'count_now' => $count_now,
            'active_from' => $active_from, 'active_to' => $active_to, 'status' => $status
        ]);
        $discountHelper = new DiscountHelper();
        $result = $discountHelper->checkDiscountCode($code, 1);
        $this->assertEquals($expected, (!$expected)?$result:$result->code);
    }

    /**
     * @return array
     */
    function checkDiscountCodeProvider() {
        return [
            'no such code' => ['no-code', 0, '2018-01-01', '2028-01-01', 0, 'N;', false],
            'status no active' => ['code', 1, '2018-01-01', '2028-01-01', 0, 'N;', false],
            'active time too soon' => ['code', 0, '2025-01-01', '2028-01-01', 0, 'N;', false],
            'active time too late' => ['code', 0, '2018-01-01', '2018-02-01', 0, 'N;', false],
            'all used' => ['code', 0, '2018-01-01', '2028-01-01', 1, 'N;', false],
            'not for this day' => ['code', 0, '2018-01-01', '2028-01-01', 0, 'a:1:{i:0;s:1:"2";}', false],
            'only for this day' => ['code', 0, '2018-01-01', '2028-01-01', 0, 'a:1:{i:0;s:1:"1";}', 'code'],
            'OK' => ['code', 0, '2018-01-01', '2028-01-01', 0, 'N;', 'code'],
        ];
    }
}
