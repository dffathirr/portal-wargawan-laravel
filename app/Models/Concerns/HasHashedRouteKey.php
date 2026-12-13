<?php

namespace App\Models\Concerns;

use App\Support\IdHasher;

trait HasHashedRouteKey
{
    public function getRouteKey(): string
    {
        return IdHasher::encode((int) $this->getKey(), $this->getTable());
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null && $field !== $this->getRouteKeyName()) {
            return parent::resolveRouteBinding($value, $field);
        }

        $id = IdHasher::decode((string) $value, $this->getTable());

        if ($id === null) {
            return null;
        }

        return $this->where($this->getKeyName(), $id)->first();
    }
}
