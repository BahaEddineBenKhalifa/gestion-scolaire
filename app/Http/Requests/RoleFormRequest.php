<?php

namespace App\Http\Requests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

abstract class RoleFormRequest extends FormRequest
{
    protected function hasRole(string ...$roles): bool
    {
        return $this->user() !== null && in_array($this->user()->role, $roles, true);
    }

    protected function routeModelId(string ...$parameters): ?int
    {
        foreach ($parameters as $parameter) {
            $model = $this->route($parameter);

            if ($model instanceof Model) {
                return $model->getKey();
            }

            if (is_numeric($model)) {
                return (int) $model;
            }
        }

        return null;
    }
}
