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
                'created' => '2025-03-06 08:55:46',
                'modified' => '2025-03-06 08:55:46',
                'username' => '',
                'password' => '',
            ],
        ];
        parent::init();
    }
}
