<?php

namespace Tests\Unit\ParcelManagement\Http\Requests;

use Tests\TestCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\ParcelManagement\Http\Requests\ParcelCategoryStoreOrUpdateRequest;
use Modules\UserManagement\Entities\User;

class ParcelCategoryStoreOrUpdateRequestTest extends TestCase
{
    public function test_authorize_requires_authentication(): void
    {
        Auth::logout();
        $request = new ParcelCategoryStoreOrUpdateRequest();
        $this->assertFalse($request->authorize());

        $user = User::factory()->create();
        Auth::login($user);
        $this->assertTrue($request->authorize());
    }

    public function test_rules_require_icon_on_create(): void
    {
        $request = new ParcelCategoryStoreOrUpdateRequest();
        $rules = $request->rules();

        $validator = Validator::make([
            'category_name' => 'Small',
            'short_desc' => 'Desc',
        ], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('category_icon', $validator->errors()->toArray());
    }

    public function test_rules_allow_missing_icon_on_update(): void
    {
        $request = new ParcelCategoryStoreOrUpdateRequest();
        $request->merge(['id' => 'id-1']);
        $rules = $request->rules();

        $validator = Validator::make([
            'id' => 'id-1',
            'category_name' => 'Updated',
            'short_desc' => 'Desc',
        ], $rules);

        $this->assertFalse($validator->fails());
    }
}
