<?php

namespace Tests\Unit\ParcelManagement\Http\Requests;

use Tests\TestCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\ParcelManagement\Http\Requests\ParcelWeightStoreOrUpdateRequest;
use Modules\UserManagement\Entities\User;

class ParcelWeightStoreOrUpdateRequestTest extends TestCase
{
    public function test_authorize_requires_authentication(): void
    {
        Auth::logout();
        $request = new ParcelWeightStoreOrUpdateRequest();
        $this->assertFalse($request->authorize());

        $user = User::factory()->create();
        Auth::login($user);
        $this->assertTrue($request->authorize());
    }

    public function test_rules_require_min_and_max_on_create(): void
    {
        $request = new ParcelWeightStoreOrUpdateRequest();
        $rules = $request->rules();

        $validator = Validator::make([], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('min_weight', $validator->errors()->toArray());
        $this->assertArrayHasKey('max_weight', $validator->errors()->toArray());
    }

    public function test_rules_allow_missing_min_max_on_update(): void
    {
        $request = new ParcelWeightStoreOrUpdateRequest();
        $request->merge(['id' => 'id-1']);
        $rules = $request->rules();

        $validator = Validator::make([
            'id' => 'id-1',
        ], $rules);

        $this->assertFalse($validator->fails());
    }
}
