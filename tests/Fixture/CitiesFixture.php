<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CitiesFixture
 */
class CitiesFixture extends TestFixture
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
                'name' => '',
                'country' => '',
                'created' => '2025-03-06 15:23:43',
                'modified' => '2025-03-06 15:23:43',
            ],
        ];
        parent::init();
    }
}
