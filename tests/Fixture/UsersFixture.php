<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersFixture
 */
class UsersFixture extends TestFixture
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
                'username' => '',
                'password' => '',
                'created' => '2025-03-06 15:24:12',
                'modified' => '2025-03-06 15:24:12',
            ],
        ];
        parent::init();
    }
}
