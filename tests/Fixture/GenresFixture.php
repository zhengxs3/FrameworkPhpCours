<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * GenresFixture
 */
class GenresFixture extends TestFixture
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
                'created' => '2025-03-06 14:41:03',
                'modified' => '2025-03-06 14:41:03',
                'name' => '',
            ],
        ];
        parent::init();
    }
}
