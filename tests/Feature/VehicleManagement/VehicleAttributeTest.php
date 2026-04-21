<?php

namespace Tests\Feature\VehicleManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Modules\VehicleManagement\Database\Factories\VehicleBrandFactory;
use Modules\VehicleManagement\Database\Factories\VehicleModelFactory;
use Modules\VehicleManagement\Database\Factories\VehicleCategoryFactory;

class VehicleAttributeTest extends TestCase
{
    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 01. Admin Vehicle Attribute Get Brand
    * /admin/vehicle/attribute-setup/brand
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminVehicleAttributeBrand);
        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.brand.index');
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 02. Admin Vehicle Attribute Store Brand
    * /admin/vehicle/attribute-setup/brand/store
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_store_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init body parameters for request
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 03. Admin Vehicle Attribute Get Edit Brand
    * /admin/vehicle/attribute-setup/brand/edit/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_edit_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $response = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeEditBrand
            . "/" . $brandID);

        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.brand.edit');
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 04. Admin Vehicle Attribute Put Update Brand
    * /admin/vehicle/attribute-setup/brand/update/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_put_update_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        // update the current brand
        $updatedBrandParams = (new VehicleBrandFactory())->updateVehicleBrandReq()->make();
        $response = $this->put(
            $this->appConfig->restUrl
                . str_replace("{id}", (string) $brandID, $this->appConfig->adminVehicleAttributeUpdateBrand),
            [
                'brand_name' => $updatedBrandParams->brand_name,
                'short_desc' => $updatedBrandParams->short_desc,
            ]
        );

        $response->assertStatus(302)
            ->assertRedirect(route('admin.vehicle.attribute-setup.brand.index'));
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 05. Admin Vehicle Attribute Soft Delete Brand
    * /admin/vehicle/attribute-setup/brand/delete/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_soft_delete_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        // delete vehicle brand with id
        $this->baseFlowAdminVehicleSoftDeleteAttributeBrand($brandID);
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 06. Admin Vehicle Attribute Update Status Brand
    * /admin/vehicle/attribute-setup/brand/status
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_status_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $statusParams = [
            'status' => "1",
            'id' => $brandID,
        ];

        $response = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeStatusBrand
            . '?' . http_build_query($statusParams));

        $response->assertStatus(200);
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 07. Admin Vehicle Attribute Get Trashed Brand
    * /admin/vehicle/attribute-setup/brand/trashed
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_get_attribute_brand_trashed(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeTrashedBrand
            . "?search="
        );

        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.brand.trashed');
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 08. Admin Vehicle Attribute Restore Brand
    * /admin/vehicle/attribute-setup/brand/restore/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_restore_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $this->baseFlowAdminVehicleSoftDeleteAttributeBrand($brandID);

        // restore the vehicle brand which was soft deleted
        $response = $this->get($this->appConfig->restUrl
            . str_replace("{id}", (string) $brandID, $this->appConfig->adminVehicleAttributeRestoreBrand));

        $response->assertStatus(302)
            ->assertRedirect(route('admin.vehicle.attribute-setup.brand.index'));
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 09. Admin Vehicle Attribute Get Model
    * /admin/vehicle/attribute-setup/model
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminVehicleAttributeModel);
        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.model.index');
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 10. Admin Vehicle Attribute Store Model
    * /admin/vehicle/attribute-setup/model/store
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_store_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        //init body parameters for request
        $createdModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();
        $this->baseFlowAdminVehicleCreateAttributeModel([
            'name' => $createdModelReq->name,
            'brand_id' => $brandID,
            'seat_capacity' => $createdModelReq->seat_capacity,
            'maximum_weight' => $createdModelReq->maximum_weight,
            'hatch_bag_capacity' => $createdModelReq->hatch_bag_capacity,
            'engine' => $createdModelReq->engine,
            'short_desc' => $createdModelReq->short_desc,
            'model_image' => $createdModelReq->model_image,
        ]);
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 11. Admin Vehicle Attribute Get Edit Model
    * /admin/vehicle/attribute-setup/model/edit/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_edit_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $createdModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();
        $modelID = $this->baseFlowAdminVehicleCreateAttributeModel([
            'name' => $createdModelReq->name,
            'brand_id' => $brandID,
            'seat_capacity' => $createdModelReq->seat_capacity,
            'maximum_weight' => $createdModelReq->maximum_weight,
            'hatch_bag_capacity' => $createdModelReq->hatch_bag_capacity,
            'engine' => $createdModelReq->engine,
            'short_desc' => $createdModelReq->short_desc,
            'model_image' => $createdModelReq->model_image,
        ]);

        $res = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeEditModel
            . "/" . $modelID);

        $res->assertStatus(200)->assertViewIs('vehiclemanagement::admin.model.edit');
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 12. Admin Vehicle Attribute Put Update Model
    * /admin/vehicle/attribute-setup/model/update/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_put_update_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $createdModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();
        $modelID = $this->baseFlowAdminVehicleCreateAttributeModel([
            'name' => $createdModelReq->name,
            'brand_id' => $brandID,
            'seat_capacity' => $createdModelReq->seat_capacity,
            'maximum_weight' => $createdModelReq->maximum_weight,
            'hatch_bag_capacity' => $createdModelReq->hatch_bag_capacity,
            'engine' => $createdModelReq->engine,
            'short_desc' => $createdModelReq->short_desc,
            'model_image' => $createdModelReq->model_image,
        ]);

        $updatedModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();

        $res = $this->put($this->appConfig->restUrl
            . str_replace("{id}", (string) $modelID, $this->appConfig->adminVehicleAttributeUpdateModel),
            [
                'name' => $updatedModelReq->name,
                'brand_id' => $brandID,
                'seat_capacity' => $updatedModelReq->seat_capacity,
                'maximum_weight' => $updatedModelReq->maximum_weight,
                'hatch_bag_capacity' => $updatedModelReq->hatch_bag_capacity,
                'engine' => $updatedModelReq->engine,
                'short_desc' => $updatedModelReq->short_desc,
            ]);

        $res->assertStatus(302)->assertRedirect(route('admin.vehicle.attribute-setup.model.index'));
        $this->assertDatabaseHas('vehicle_models', [
            'name' => $updatedModelReq->name,
            'brand_id' => $brandID,
        ]);
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 13. Admin Vehicle Attribute Soft Delete Model
    * /admin/vehicle/attribute-setup/model/delete/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_soft_delete_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $createdModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();
        $modelID = $this->baseFlowAdminVehicleCreateAttributeModel([
            'name' => $createdModelReq->name,
            'brand_id' => $brandID,
            'seat_capacity' => $createdModelReq->seat_capacity,
            'maximum_weight' => $createdModelReq->maximum_weight,
            'hatch_bag_capacity' => $createdModelReq->hatch_bag_capacity,
            'engine' => $createdModelReq->engine,
            'short_desc' => $createdModelReq->short_desc,
            'model_image' => $createdModelReq->model_image,
        ]);

       $this->baseFlowAdminVehicleAttributeSoftDeleteModel($modelID);
    }

    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 14. Admin Vehicle Attribute Get Trashed Model
    * /admin/vehicle/attribute-setup/model/trashed
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_trashed_brand(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeTrashModel
            . "?search=");

        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.model.trashed');
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 15. Admin Vehicle Attribute Get Restore Model
    * /admin/vehicle/attribute-setup/model/restore/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_restore_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $createdModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();
        $modelID = $this->baseFlowAdminVehicleCreateAttributeModel([
            'name' => $createdModelReq->name,
            'brand_id' => $brandID,
            'seat_capacity' => $createdModelReq->seat_capacity,
            'maximum_weight' => $createdModelReq->maximum_weight,
            'hatch_bag_capacity' => $createdModelReq->hatch_bag_capacity,
            'engine' => $createdModelReq->engine,
            'short_desc' => $createdModelReq->short_desc,
            'model_image' => $createdModelReq->model_image,
        ]);

        $this->baseFlowAdminVehicleAttributeSoftDeleteModel($modelID);

        $response = $this->get($this->appConfig->restUrl
            . str_replace("{id}", (string) $modelID, $this->appConfig->adminVehicleAttributeRestoreModel));

        $response->assertStatus(302)
            ->assertRedirect(route('admin.vehicle.attribute-setup.model.index'));
    }



    /** test Admin Vehicle Attribute
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 16. Admin Vehicle Attribute Hard Delete Model
    * /admin/vehicle/attribute-setup/model/permanent-delete/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_hard_delete_model(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $createdBrandReq = (new VehicleBrandFactory())->createVehicleBrandReq()->make();
        $brandID = $this->baseFlowAdminVehicleCreateAttributeBrand($createdBrandReq);

        $createdModelReq = (new VehicleModelFactory())->createVehicleModelReq()->make();
        $modelID = $this->baseFlowAdminVehicleCreateAttributeModel([
            'name' => $createdModelReq->name,
            'brand_id' => $brandID,
            'seat_capacity' => $createdModelReq->seat_capacity,
            'maximum_weight' => $createdModelReq->maximum_weight,
            'hatch_bag_capacity' => $createdModelReq->hatch_bag_capacity,
            'engine' => $createdModelReq->engine,
            'short_desc' => $createdModelReq->short_desc,
            'model_image' => $createdModelReq->model_image,
        ]);

        $this->baseFlowAdminVehicleAttributeSoftDeleteModel($modelID);

        $response = $this->delete($this->appConfig->restUrl
            . str_replace("{id}", (string) $modelID, $this->appConfig->adminVehicleAttributeHardDeleteModel));

        $response->assertStatus(302);
        $this->assertDatabaseMissing('vehicle_models', [
            'id' => $modelID,
        ]);
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 17. Admin Vehicle Attribute Get Categories
    * /admin/vehicle/attribute-setup/category
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_categories(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminVehicleAttributeCategory);
        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.category.index');
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 18. Admin Vehicle Attribute Store Categories
    * /admin/vehicle/attribute-setup/category/store
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_store_categories(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init body parameters for request
        $categoryReq = (new VehicleCategoryFactory())->createVehicleCategoryReq()->make();
        $this->baseFlowAdminVehicleAttributeCreateCategory($categoryReq);
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 19. Admin Vehicle Attribute Get Edit categories
    * /admin/vehicle/attribute-setup/category/edit/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_edit_category(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $categoryReq = (new VehicleCategoryFactory())->createVehicleCategoryReq()->make();
        $categoryID = $this->baseFlowAdminVehicleAttributeCreateCategory($categoryReq);

        $response = $this->get($this->appConfig->restUrl
            . str_replace("{id}", (string) $categoryID, $this->appConfig->adminVehicleAttributeEditCategory));

        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.category.edit');
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 20. Admin Vehicle Attribute Put Update Categories
    * /admin/vehicle/attribute-setup/category/update/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_put_update_category(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data brand test: createdBrandParams
        $categoryReq = (new VehicleCategoryFactory())->createVehicleCategoryReq()->make();
        $categoryID = $this->baseFlowAdminVehicleAttributeCreateCategory($categoryReq);

        // update the current brand
        $updatedCategoryReq = (new VehicleCategoryFactory())->createVehicleCategoryReq()->make();
        $response = $this->put(
            $this->appConfig->restUrl
                . str_replace("{id}", (string) $categoryID, $this->appConfig->adminVehicleAttributeUpdateCategory),
            [
                'category_name' => $updatedCategoryReq->category_name,
                'type'          => $updatedCategoryReq->type,
                'short_desc'    => $updatedCategoryReq->short_desc,
            ]
        );

        $response->assertStatus(302)->assertRedirect(route('admin.vehicle.attribute-setup.category.index'));
        $this->assertDatabaseHas('vehicle_categories', [
                'id'   => $categoryID,
                'name' => $updatedCategoryReq->category_name,
            ]);
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 21. Admin Vehicle Attribute Soft Delete Categories
    * /admin/vehicle/attribute-setup/category/delete/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_soft_delete_category(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data category test
        $categoryReq = (new VehicleCategoryFactory())->createVehicleCategoryReq()->make();
        $categoryID = $this->baseFlowAdminVehicleAttributeCreateCategory($categoryReq);

        // delete the created category
        $this->baseFlowAdminVehicleAttributeSoftDeleteCategory($categoryID);
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 22. Admin Vehicle Attribute Get Trashed Categories
    * /admin/vehicle/attribute-setup/category/trashed
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_get_trashed_category(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeTrashedCategory
            . "?search=");
        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.category.trashed');
    }



    /** test Admin Vehicle Attribute Category
    * =========================================
    * ADMIN VEHICLE ATTRIBUTE
    * =========================================
    * 23. Admin Vehicle Attribute Restore Categories
    * /admin/vehicle/attribute-setup/category/restore/{id}
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_attribute_restore_category(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data category test
        $categoryReq = (new VehicleCategoryFactory())->createVehicleCategoryReq()->make();
        $categoryID = $this->baseFlowAdminVehicleAttributeCreateCategory($categoryReq);

        // delete the created category
        $this->baseFlowAdminVehicleAttributeSoftDeleteCategory($categoryID);

        // restore the category which deleted
        $response = $this->get($this->appConfig->restUrl
            . str_replace("{id}", (string) $categoryID, $this->appConfig->adminVehicleAttributeRestoreCategory));

        $response->assertStatus(302)
            ->assertRedirect(route('admin.vehicle.attribute-setup.category.index'));
    }
}
