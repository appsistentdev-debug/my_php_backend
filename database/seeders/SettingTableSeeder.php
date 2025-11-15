<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->insert([
            // currency and taxes
            ["key" => "currency_code", "value" => "USD", "type" => "string", "possible_values" => null, "description" => null],
            ["key" => "currency_icon", "value" => "$", "type" => "string", "possible_values" => null, "description" => null],
            ["key" => "tax_in_percent", "value" => "10", "type" => "numeric", "possible_values" => null, "description" => null],

            // contact information
            ["key" => "support_email", "value" => "admin@example.com", "type" => "string", "possible_values" => null, "description" => null],
            ["key" => "support_phone", "value" => "8181818118", "type" => "string", "possible_values" => null, "description" => null],

            // delivery fee
            ["key" => "delivery_fee_set_by", "value" => "admin", "type" => "single_list", "possible_values" => "admin,store,distance", "description" => "Who set the delivery fee"],
            ["key" => "delivery_fee", "value" => "25", "type" => "numeric", "possible_values" => null, "description" => "Applicable when delivery fee is set by distance"],
            ["key" => "delivery_fee_per_km_charge", "value" => "5", "type" => "numeric", "possible_values" => null, "description" => "Applicable when delivery fee is set by distance"],

            ["key" => "distance_metric", "value" => "KM", "type" => "single_list", "possible_values" => "KM", "description" => null],
            ["key" => "refer_amount", "value" => "50", "type" => "numeric", "possible_values" => null, "description" => "Referral bonus amount"],
            ["key" => "delivery_distance", "value" => "8000", "type" => "numeric", "possible_values" => null, "description" => "Delivery distance in meters"],

            // meta
            // ["key" => "privacy_policy", "value" => "Demo privacy policy"],
            // ["key" => "about_us", "value" => "Demo privacy policy"],
            ["key" => "terms", "value" => "Demo Terms and Condition", "type" => "text", "possible_values" => null, "description" => "Terms and Conditions for the application"],

            // commision
            ["key" => "admin_commision_type", "value" => "percent", "type" => "string", "possible_values" => "fixed,percent", "description" => "Commission type for admin"],
            ["key" => "admin_commision_value", "value" => "10", "type" => "numeric", "possible_values" => null, "description" => null],

            ["key" => "vendor_type", "value"=> "food,grocery,medicine,petfood,meat", "type" => "string", "possible_values" => null, "description" => "Available Vendor types"],

            ["key" => "ride_accept_duration", "value" => "30", "type" => "numeric", "possible_values" => null, "description" => "Ride acceptance duration in seconds"],

            ["key" => "enabled_services", "value" => "", "type" => "multi_list", "possible_values" => "service,cab,ride", "description" => "Enabled services in the application"],
        ]);
    }
}
