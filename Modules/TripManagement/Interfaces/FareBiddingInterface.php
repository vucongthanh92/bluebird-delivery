<?php

namespace Modules\TripManagement\Interfaces;


use App\Repositories\Interfaces\BaseRepositoryInterface;

interface FareBiddingInterface extends BaseRepositoryInterface
{
    function destroyData($attributes): mixed;
    function getByMany($attributes): mixed;
    function updateMultiple(array $attributes, array $ids): int;
}
