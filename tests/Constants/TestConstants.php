<?php

namespace Tests\Constants;

class TestConstants
{
    public static array $configEndPoint = [
        // auth module
        'authLogin'  => '/admin/auth/login',
        'authLogout' => '/admin/auth/logout',

        // health check
        'healthcheckCache' => '/healthcheck/cache',
        'healthcheckFCM'   => '/healthcheck/notification/fcm',

        // admin module
        'adminIndex' => '/admin',
        'adminRecentTripActivity'  => '/admin/recent-trip-activity',
        'adminLeaderBoardDriver'   => '/admin/leader-board-driver',
        'adminLeaderBoardCustomer' => '/admin/leader-board-customer',
        'adminEarningStatistics'   => '/admin/earning-statistics',
        'adminZoneWiseStatistics'  => '/admin/zone-wise-statistics',
        'adminProfileSettings'     => '/admin/settings',
        'adminUpdateProfile'       => '/admin/update-profile/',
        'adminSeenNotification'    => '/admin/seen-notification',
        'adminGetNotification'     => '/admin/get-notifications',
        'adminGetLocale'           => "/lang/{locale}",

        // business module
        'adminBusinessSetupInfo'            => '/admin/business/setup/info',
        'adminBusinessSetupDriver'          => '/admin/business/setup/driver',
        'adminBusinessSetupCustomer'        => '/admin/business/setup/customer',
        'adminBusinessSetupTripFarePenalty' => '/admin/business/setup/trip-fare/penalty',
        'adminBusinessSetupTripFareTrips'   => '/admin/business/setup/trip-fare/trips',
        'adminBusinessSetupInfoSetting'     => '/admin/business/setup/info/settings',

        'apiCustomerConfiguration'          => '/api/customer/configuration',
        'apiDriverConfiguration'            => '/api/driver/configuration',

        // vehicle attribute - brand
        'adminVehicleAttributeBrand'            => '/admin/vehicle/attribute-setup/brand',
        'adminVehicleAttributeStoreBrand'       => '/admin/vehicle/attribute-setup/brand/store',
        'adminVehicleAttributeEditBrand'        => '/admin/vehicle/attribute-setup/brand/edit',
        'adminVehicleAttributeUpdateBrand'      => '/admin/vehicle/attribute-setup/brand/update/{id}',
        'adminVehicleAttributeSoftDeleteBrand'  => '/admin/vehicle/attribute-setup/brand/delete/{id}',
        'adminVehicleAttributeHardDeleteBrand'  => '/admin/vehicle/attribute-setup/brand/permanent-delete/{id}',
        'adminVehicleAttributeStatusBrand'      => '/admin/vehicle/attribute-setup/brand/status',
        'adminVehicleAttributeTrashedBrand'     => '/admin/vehicle/attribute-setup/brand/trashed',
        'adminVehicleAttributeRestoreBrand'     => '/admin/vehicle/attribute-setup/brand/restore/{id}',

        // vehicle attribute - model
        'adminVehicleAttributeModel'           => '/admin/vehicle/attribute-setup/model',
        'adminVehicleAttributeStoreModel'      => '/admin/vehicle/attribute-setup/model/store',
        'adminVehicleAttributeEditModel'       => '/admin/vehicle/attribute-setup/model/edit',
        'adminVehicleAttributeUpdateModel'     => '/admin/vehicle/attribute-setup/model/update/{id}',
        'adminVehicleAttributeDeleteModel'     => '/admin/vehicle/attribute-setup/model/delete/{id}',
        'adminVehicleAttributeTrashModel'      => '/admin/vehicle/attribute-setup/model/trashed',
        'adminVehicleAttributeRestoreModel'    => '/admin/vehicle/attribute-setup/model/restore/{id}',
        'adminVehicleAttributeHardDeleteModel' => '/admin/vehicle/attribute-setup/model/permanent-delete/{id}',

        // vehicle attribute - category
        'adminVehicleAttributeCategory'           => '/admin/vehicle/attribute-setup/category',
        'adminVehicleAttributeStoreCategory'      => '/admin/vehicle/attribute-setup/category/store',
        'adminVehicleAttributeEditCategory'       => '/admin/vehicle/attribute-setup/category/edit/{id}',
        'adminVehicleAttributeUpdateCategory'     => '/admin/vehicle/attribute-setup/category/update/{id}',
        'adminVehicleAttributeSoftDeleteCategory' => '/admin/vehicle/attribute-setup/category/delete/{id}',
        'adminVehicleAttributeTrashedCategory'    => '/admin/vehicle/attribute-setup/category/trashed',
        'adminVehicleAttributeRestoreCategory'    => '/admin/vehicle/attribute-setup/category/restore/{id}',

        // vehicle management
        'adminVehiclePageIndex'  => '/admin/vehicle',
        'adminVehiclePageCreate' => '/admin/vehicle/create',

        // admin driver level
        'adminDriverLevelStore' => '/admin/driver/level/store',

        // admin driver management
        'adminDriverPageIndex'  => '/admin/driver',
        'adminDriverPageCreate' => '/admin/driver/create',
        'adminDriverStore'      => '/admin/driver/store',

        // api driver management
        'apiDriverAuthLogin'          => '/api/driver/auth/login',
        'apiDriverGetInfo'            => '/api/driver/info',
        'apiDriverStoreLiveLocation'  => '/api/user/store-live-location',
        'apiDriverUpdateOnlineStatus' => '/api/driver/update-online-status',
        'apiDriverGetZoneID'          => '/api/driver/config/get-zone-id',
        'apiDriverUpdateProfile'      => '/api/driver/update/profile',
        'apiDriverNotification'       => '/api/driver/notification-list',
        'apiDriverWithdrawMethod'     => '/api/driver/withdraw/methods',
        'apiDriverTransactionList'    => '/api/driver/transaction/list',


        // Test implement unit test...
        'apiUserGetLastLocation'    => '/api/user/get-last-location',
        'apiCustomerApplyCoupon'    => '/api/customer/apply-coupon',
        'apiCustomerChangeLanguage' => '/api/customer/change-language',
        'apiDriverChangeLanguage'   => '/api/driver/change-language',
        'apiDriverMyActivity'       => '/api/driver/my-activity',
        'apiDriverIncomeStatement'  => '/api/driver/income-statement',
        'apiDriverWithdrawCreate'   => '/api/driver/withdraw/create',
        'apiDriverWithdrawPending'  => '/api/driver/withdraw/pending',
        'apiDriverWithdrawPendingRequest'  => '/api/driver/withdraw/pending-request',
        'apiDriverWithdrawMethodInfoCreate' => '/api/driver/withdraw-method-info/create',
        'apiDriverWithdrawSettled'  => '/api/driver/withdraw/settled',
        'apiDriverWithdrawSettledRequest'  => '/api/driver/withdraw/settled-request',
        'apiDriverActivityLeaderboard'  => '/api/driver/activity/leaderboard',
        'apiDriverDailyIncome'  => '/api/driver/activity/daily-income',
        'apiDriverWithdrawMethodInfoList'  => '/api/driver/withdraw-method-info/list',
        // ... End Test implement unit test


        // admin customer level
        'adminCustomerLevelPageIndex'  => '/admin/customer/level',
        'adminCustomerLevelPageCreate' => '/admin/customer/level/create',
        'adminCustomerLevelStore'      => '/admin/customer/level/store',
        'adminCustomerLevelEdit'       => '/admin/customer/level/edit/{id}',
        'adminCustomerLevelUpdate'     => '/admin/customer/level/update/{id}',
        'adminCustomerLevelLog'        => '/admin/customer/level/log',

        // admin customer management
        'adminCustomerPageIndex'  => '/admin/customer',
        'adminCustomerPageCreate' => '/admin/customer/create',
        'adminCustomerStore'      => '/admin/customer/store',
        'adminCustomerShowPage'   => '/admin/customer/show/{id}',
        'adminCustomerUpdate'     => '/admin/customer/update/{id}',


        // ** Module User Management **
        // API Customer
        'apiCustomerAuthLogin'       => '/api/customer/auth/login',
        'apiCustomerGetInfo'         => '/api/customer/info',
        'apiCustomerUpdateFcmToken'  => '/api/customer/update/fcm-token',
        'apiCustomerConfigGeoCode'   => '/api/customer/config/geocode-api',
        'apiCustomerGetZoneID'       => '/api/customer/config/get-zone-id',
        'apiCustomerGetDriverNearMe' => '/api/customer/drivers-near-me',
        'apiCustomerUpdateProfile'   => '/api/customer/update/profile',

        // API Loyalty Points
        'apiCustomerLoyaltyPointsList'    => '/api/customer/loyalty-points/list',
        'apiCustomerLoyaltyPointsConvert' => '/api/customer/loyalty-points/convert',
        'apiDriverLoyaltyPointsList'      => '/api/driver/loyalty-points/list',
        'apiDriverLoyaltyPointsConvert'   => '/api/driver/loyalty-points/convert',

        // API Level
        'apiCustomerLevelList' => '/api/customer/level',
        'apiDriverLevelList'   => '/api/driver/level',

        // ** End Module User Management **


        // ** Module Trip Management **
        // API Driver
        'apiDriverRideBid'                => '/api/driver/ride/bid',
        'apiDriverGetPendingRideList'     => '/api/driver/ride/pending-ride-list',
        'apiDriverGetOverview'            => '/api/driver/ride/overview',
        'apiDriverGetRideDetail'          => '/api/driver/ride/details/{trip_id}',
        'apiDriverLastRideDetails'        => '/api/driver/last-ride-details',
        'apiDriverRideTripAction'         => '/api/driver/ride/trip-action',
        'apiDriverRideUpdateStatus'       => '/api/driver/ride/update-status',
        'apiDriverRideMatchOTP'           => '/api/driver/ride/match-otp',
        'apiDriverRideTrackLocation'      => '/api/driver/ride/track-location',
        'apiDriverListTripRequest'        => '/api/driver/ride/list',
        'apiDriverRideResumeStatus'       => '/api/driver/ride/ride-resume-status',
        'apiDriverRideArrivalTime'        => '/api/driver/ride/arrival-time',
        'apiDriverCoordinateArrival'      => '/api/driver/ride/coordinate-arrival',
        'apiDriverRideFinalFare'          => '/api/driver/ride/final-fare',
        'apiDriverRidePayment'            => '/api/driver/ride/payment',
        'apiDriverRideWaiting'            => '/api/driver/ride/ride-waiting',
        'apiDriverRideIgnoreNotification' => '/api/driver/ride/ignore-trip-notification',
        'apiDriverParcelOngoingList'      => '/api/driver/ride/ongoing-parcel-list',
        'apiDriverParcelUnpaidList'       => '/api/driver/ride/unpaid-parcel-list',

        // API Customer
        'apiCustomerGetListBiding'         => '/api/customer/ride/bidding-list/{trip_request_id}',
        'apiCustomerRideTripAction'        => '/api/customer/ride/trip-action',
        'apiCustomerRideIgnoreBidding'     => '/api/customer/ride/ignore-bidding',
        'apiCustomerGetRideDetails'        => '/api/customer/ride/details/{trip_id}',
        'apiCustomerGetRideList'           => '/api/customer/ride/list',
        'apiCustomerGetEstimatedFare'      => '/api/customer/ride/get-estimated-fare',
        'apiCustomerRideCreate'            => '/api/customer/ride/create',
        'apiCustomerRideUpdateStatus'      => '/api/customer/ride/update-status/{trip_request_id}',
        'apiCustomerRideFinalFare'         => '/api/customer/ride/final-fare',
        'apiCustomerRideResumeStatus'      => '/api/customer/ride/ride-resume-status',
        'apiCustomerRideArrivalTime'       => '/api/customer/ride/arrival-time',
        'apiCustomerRideCoordinateArrival' => '/api/customer/ride/coordinate-arrival',
        'apiCustomerRidePayment'           => '/api/customer/ride/payment',
        'apiCustomerDigitalPayment'        => '/api/customer/ride/digital-payment',
        'apiCustomerRideTrackLocation'     => '/api/customer/ride/track-location',
        'apiCustomerRideApplyCoupon'       => '/api/customer/ride/apply-coupon',
        'apiCustomerRideCancelCoupon'      => '/api/customer/ride/cancel-coupon',
        'apiCustomerParcelOngoingList'     => '/api/customer/ride/ongoing-parcel-list',
        'apiCustomerParcelUnpaidList'      => '/api/customer/ride/unpaid-parcel-list',
        'apiCustomerRideIgnoreMultiBidding' => '/api/customer/ride/ignore-biddings',
        // ** End Module Trip Management **


        // API Broadcast Auth
        'apiBroadcastAuth' => '/broadcasting/auth',


        // ** Module Transaction Management **
        // API Driver
        'apiDriverGetListTransaction'        => '/api/driver/transaction/list',
        'apiDriverGetListTransactionPayable' => '/api/driver/transaction/payable-list',
        'apiDriverGetListTransactionWallet'  => '/api/driver/transaction/wallet-list',

        // API Customer
        'apiCustomerGetListTransaction' => '/api/customer/transaction/list',
        // ** End Module Transaction Management **


        // ** Module Parcel Management **
        // API Customer
        'apiCustomerParcelCategory'          => '/api/customer/parcel/category',
        'apiCustomerParcelVehicle'           => '/api/customer/parcel/vehicle',
        'apiCustomerParcelCreate'            => '/api/customer/parcel/create',
        'apiCustomerParcelDetails'           => '/api/customer/parcel/details/{trip_request_id}',
        'apiCustomerParcelList'              => '/api/customer/parcel/list',
        'apiCustomerParcelTrackDriver'       => '/api/customer/parcel/track-driver',
        'apiCustomerParcelSuggestedVehicle'  => '/api/customer/parcel/suggested-vehicle-category',

        // API Driver
        'apiDriverParcelUpdateStatus'        => '/api/driver/parcel/update-status',
        // ** End Module Parcel Management **
    ];
}
