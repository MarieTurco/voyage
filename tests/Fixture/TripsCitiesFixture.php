<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TripsCitiesFixture
 */
class TripsCitiesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'city_id' => 1,
                'trip_id' => 1,
                'created' => '2025-03-06 15:24:37',
                'modified' => '2025-03-06 15:24:37',
            ],
        ];
        parent::init();
    }
}
